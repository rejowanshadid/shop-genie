<?php
require_once __DIR__ . '/Auth.php';

Auth::requireRole('customer');

// The original page was a static demo. The live assistant is a floating
// widget, so keep the existing navigation entry useful by opening it on the
// product page instead of presenting a second, non-functional chat UI.
header('Location: index.php?page=products&ai_chat=open');
exit;
