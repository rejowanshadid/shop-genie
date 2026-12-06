<?php
require_once __DIR__ . '/Auth.php';
require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../models/ProductModel.php';

header('Content-Type: application/json; charset=utf-8');

function aiChatIsLocalDevelopment() {
    return in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true) || getenv('APP_ENV') === 'development';
}

function aiChatError($status, $message, $debug = []) {
    http_response_code($status);
    $response = ['success' => false, 'message' => $message];
    // Never expose credentials, request bodies, or raw provider responses.
    if (aiChatIsLocalDevelopment() && !empty($debug)) $response['debug'] = $debug;
    echo json_encode($response);
    exit;
}

function aiChatProviderRequest($url, $headers, $payload) {
    $requestId = null;
    $retryAfter = null;
    $curl = curl_init($url);
    curl_setopt_array($curl, [
        CURLOPT_POST => true, CURLOPT_POSTFIELDS => $payload, CURLOPT_HTTPHEADER => $headers,
        CURLOPT_RETURNTRANSFER => true, CURLOPT_CONNECTTIMEOUT => 10, CURLOPT_TIMEOUT => 30,
        CURLOPT_HEADERFUNCTION => function ($curl, $header) use (&$requestId, &$retryAfter) {
            if (stripos($header, 'x-request-id:') === 0 || stripos($header, 'x-goog-request-id:') === 0) $requestId = trim(substr($header, strpos($header, ':') + 1));
            if (stripos($header, 'retry-after:') === 0) $retryAfter = (int)trim(substr($header, strpos($header, ':') + 1));
            return strlen($header);
        }
    ]);
    $body = curl_exec($curl); $error = curl_error($curl); $status = (int)curl_getinfo($curl, CURLINFO_HTTP_CODE); curl_close($curl);
    return ['body' => $body, 'error' => $error, 'status' => $status, 'request_id' => $requestId, 'retry_after' => $retryAfter];
}

function aiChatExtractGeminiText($response) {
    $text = '';
    foreach (($response['steps'] ?? []) as $step) {
        if (($step['type'] ?? '') !== 'model_output') continue;
        foreach (($step['content'] ?? []) as $content) if (($content['type'] ?? '') === 'text') $text .= $content['text'] ?? '';
    }
    return trim($text);
}

function aiChatUseGemini($message, $instructions) {
    $apiKey = getenv('GEMINI_API_KEY');
    if (!$apiKey) aiChatError(503, 'The Gemini AI assistant is not configured yet. Set GEMINI_API_KEY in Apache and restart Apache.');

    $request = ['model' => getenv('GEMINI_MODEL') ?: 'gemini-3.8-flash', 'input' => $message, 'system_instruction' => $instructions, 'store' => true];
    // Official Gemini server-side state, scoped to the signed-in PHP session.
    if (!empty($_SESSION['gemini_interaction_id'])) $request['previous_interaction_id'] = $_SESSION['gemini_interaction_id'];
    $payload = json_encode($request, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
    if ($payload === false) aiChatError(500, 'Unable to prepare the Gemini request.');

    $attempt = 0;
    do {
        $result = aiChatProviderRequest('https://generativelanguage.googleapis.com/v1beta/interactions', ['Content-Type: application/json', 'x-goog-api-key: ' . $apiKey], $payload);
        if ($result['status'] !== 503 || $attempt >= 2) break;

        // Retry temporary Gemini capacity errors at most twice. Bound the wait
        // so a malformed header cannot hold the PHP request indefinitely.
        $retryDelay = max(1, min(30, (int)($result['retry_after'] ?: 1)));
        $attempt++;
        sleep($retryDelay);
    } while (true);
    if ($result['body'] === false || $result['error']) {
        error_log('Gemini connection failed: ' . $result['error']);
        aiChatError(502, 'The Gemini AI assistant could not be reached. Please try again.', ['curl_error' => $result['error']]);
    }
    $response = json_decode($result['body'], true);
    if ($result['status'] < 200 || $result['status'] >= 300 || !is_array($response)) {
        $apiError = is_array($response) ? ($response['error'] ?? []) : [];
        $apiStatus = preg_replace('/[^A-Z_]/', '', (string)($apiError['status'] ?? 'UNKNOWN'));
        $apiCode = preg_replace('/[^a-zA-Z0-9_-]/', '', (string)($apiError['code'] ?? 'unknown'));
        $apiMessage = preg_replace('/[\r\n\x00-\x1F\x7F]/', ' ', (string)($apiError['message'] ?? 'No provider message'));
        $apiMessage = mb_substr($apiMessage, 0, 300);
        error_log('Gemini API error: http_status=' . $result['status'] . ' api_status=' . $apiStatus . ' api_code=' . $apiCode . ' retries=' . $attempt . ' provider_message=' . $apiMessage . ($result['request_id'] ? ' request_id=' . $result['request_id'] : ''));
        $debug = ['http_status' => $result['status'], 'api_status' => $apiStatus, 'api_code' => $apiCode];
        if ($result['request_id']) $debug['request_id'] = $result['request_id'];
        if ($result['status'] === 503 || $apiCode === 'service_unavailable') aiChatError(503, 'Gemini is temporarily busy. Please try again in 30 seconds.', $debug);
        if ($result['status'] === 429 || $apiStatus === 'RESOURCE_EXHAUSTED') aiChatError(429, 'The Gemini free-tier request limit has been reached. Please wait and try again later.', $debug);
        if ($result['status'] === 401 || $result['status'] === 403) aiChatError(503, 'Gemini rejected the server API key. Check GEMINI_API_KEY and its Google AI Studio project permissions.', $debug);
        if ($result['status'] === 404) aiChatError(503, 'The configured Gemini model is unavailable. Check GEMINI_MODEL.', $debug);
        aiChatError(502, 'The Gemini AI assistant could not respond right now. Please try again.', $debug);
    }
    $reply = aiChatExtractGeminiText($response);
    if ($reply === '') aiChatError(502, 'Gemini returned an empty response. Please try again.');
    if (!empty($response['id'])) $_SESSION['gemini_interaction_id'] = $response['id'];
    return $reply;
}

// Retained only as an explicit manual fallback. It is never called unless
// AI_PROVIDER=openai is set in Apache.
function aiChatUseOpenAi($message, $instructions, $history) {
    $apiKey = getenv('OPENAI_API_KEY');
    if (!$apiKey) aiChatError(503, 'The OpenAI fallback is not configured.');
    $input = $history; $input[] = ['role' => 'user', 'content' => $message];
    $payload = json_encode(['model' => getenv('OPENAI_MODEL') ?: 'gpt-6-astra', 'instructions' => $instructions, 'input' => $input, 'max_output_tokens' => 500, 'store' => false], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
    $result = aiChatProviderRequest('https://api.openai.com/v1/responses', ['Content-Type: application/json', 'Authorization: Bearer ' . $apiKey], $payload);
    $response = json_decode($result['body'], true);
    if ($result['body'] === false || $result['error'] || $result['status'] < 200 || $result['status'] >= 300 || !is_array($response)) {
        error_log('OpenAI fallback request failed: http_status=' . $result['status']); aiChatError(502, 'The configured OpenAI fallback could not respond.');
    }
    $reply = trim((string)($response['output_text'] ?? ''));
    if ($reply === '') foreach (($response['output'] ?? []) as $output) foreach (($output['content'] ?? []) as $content) if (($content['type'] ?? '') === 'output_text') $reply .= $content['text'] ?? '';
    if (trim($reply) === '') aiChatError(502, 'The OpenAI fallback returned an empty response.');
    return trim($reply);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') aiChatError(405, 'Method not allowed.');
if (!Auth::isLoggedIn() || Auth::getUserRole() !== 'customer') aiChatError(401, 'Please sign in as a customer to use the AI assistant.');
if (empty($_SESSION['ai_chat_csrf_token']) || !hash_equals($_SESSION['ai_chat_csrf_token'], $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '')) aiChatError(403, 'Your chat session has expired. Refresh the page and try again.');

$requests = array_values(array_filter($_SESSION['ai_chat_rate_limit'] ?? [], function ($timestamp) { return $timestamp > time() - 60; }));
if (count($requests) >= 12) aiChatError(429, 'You are sending messages too quickly. Please wait a minute and try again.');
$data = json_decode(file_get_contents('php://input'), true);
if (!is_array($data)) aiChatError(400, 'Invalid request data.');
$message = trim(preg_replace('/[\x00-\x1F\x7F]/u', ' ', (string)($data['message'] ?? '')));
if ($message === '' || mb_strlen($message) > 1000) aiChatError(422, 'Please send a message between 1 and 1000 characters.');

$history = [];
foreach (array_slice((array)($data['history'] ?? []), -10) as $item) {
    $role = $item['role'] ?? ''; $content = trim((string)($item['content'] ?? ''));
    if (in_array($role, ['user', 'assistant'], true) && $content !== '') $history[] = ['role' => $role, 'content' => mb_substr($content, 0, 1000)];
}

$db = (new Database())->getConnection();
if (!$db) aiChatError(503, 'Product information is temporarily unavailable.');
$products = (new ProductModel($db))->searchForChat($message);
$catalog = [];
foreach ($products as $product) $catalog[] = ['id' => (int)$product['id'], 'name' => $product['name'], 'category' => $product['category_name'] ?? 'General', 'price' => number_format((float)$product['price'], 2, '.', ''), 'availability' => (int)$product['stock_quantity'] > 0 ? 'In stock (' . (int)$product['stock_quantity'] . ' available)' : 'Out of stock', 'description' => mb_substr((string)$product['description'], 0, 500), 'url' => 'index.php?page=product-details&id=' . (int)$product['id']];

$instructions = "You are ShopGenie's helpful shopping assistant. Use ONLY the supplied product catalog for any claim about ShopGenie products, prices, categories, stock, or availability. Never invent a product, price, discount, feature, or availability. Recommend only products marked In stock. If the catalog does not contain a suitable match, say so plainly and invite the customer to try a different search. Keep answers concise. When recommending a listed product, state its exact name and price. Product cards with verified links are displayed separately.\n\nVerified catalog for this request:\n" . json_encode($catalog, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
$provider = strtolower(getenv('AI_PROVIDER') ?: 'gemini');
if ($provider === 'gemini') $reply = aiChatUseGemini($message, $instructions);
elseif ($provider === 'openai') $reply = aiChatUseOpenAi($message, $instructions, $history);
else aiChatError(503, 'AI_PROVIDER must be set to gemini or openai.');

$requests[] = time(); $_SESSION['ai_chat_rate_limit'] = $requests;
echo json_encode(['success' => true, 'reply' => $reply, 'products' => $catalog]);
