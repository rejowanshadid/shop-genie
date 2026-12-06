<?php
class OrderModel {
    private $conn;
    private $table_orders = "orders";
    private $table_items = "order_items";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function createOrder($user_id, $total_amount, $shipping_name, $shipping_email, $shipping_address, $shipping_city, $shipping_zip, $payment_method, $cart_items) {
        try {
            $this->conn->beginTransaction();

            // Insert into orders
            $query = "INSERT INTO " . $this->table_orders . " 
                      (user_id, total_amount, shipping_name, shipping_email, shipping_address, shipping_city, shipping_zip, payment_method) 
                      VALUES (:user_id, :total_amount, :shipping_name, :shipping_email, :shipping_address, :shipping_city, :shipping_zip, :payment_method)";
            $stmt = $this->conn->prepare($query);
            
            $stmt->bindParam(':user_id', $user_id);
            $stmt->bindParam(':total_amount', $total_amount);
            $stmt->bindParam(':shipping_name', $shipping_name);
            $stmt->bindParam(':shipping_email', $shipping_email);
            $stmt->bindParam(':shipping_address', $shipping_address);
            $stmt->bindParam(':shipping_city', $shipping_city);
            $stmt->bindParam(':shipping_zip', $shipping_zip);
            $stmt->bindParam(':payment_method', $payment_method);
            
            $stmt->execute();
            $order_id = $this->conn->lastInsertId();

            // Insert into order_items
            $item_query = "INSERT INTO " . $this->table_items . " 
                           (order_id, product_id, seller_id, quantity, price) 
                           VALUES (:order_id, :product_id, :seller_id, :quantity, :price)";
            $item_stmt = $this->conn->prepare($item_query);

            foreach ($cart_items as $item) {
                $item_stmt->bindParam(':order_id', $order_id);
                $item_stmt->bindParam(':product_id', $item['product_id']);
                $item_stmt->bindParam(':seller_id', $item['seller_id']); // Assuming cart item joins with product to get seller_id
                $item_stmt->bindParam(':quantity', $item['quantity']);
                $item_stmt->bindParam(':price', $item['product_price']); // Price at time of order
                $item_stmt->execute();
            }

            $this->conn->commit();
            return $order_id;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }

    public function getUserOrders($user_id) {
        $query = "SELECT * FROM " . $this->table_orders . " WHERE user_id = :user_id ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    public function getOrderDetails($order_id) {
        $query = "SELECT * FROM " . $this->table_orders . " WHERE id = :order_id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':order_id', $order_id);
        $stmt->execute();
        
        $order = $stmt->fetch();
        
        if ($order) {
            $items_query = "SELECT oi.*, p.name as product_name, p.image_url 
                            FROM " . $this->table_items . " oi 
                            JOIN products p ON oi.product_id = p.id 
                            WHERE oi.order_id = :order_id";
            $items_stmt = $this->conn->prepare($items_query);
            $items_stmt->bindParam(':order_id', $order_id);
            $items_stmt->execute();
            
            $order['items'] = $items_stmt->fetchAll();
        }
        
        return $order;
    }

    public function getSellerOrders($seller_id) {
        $query = "SELECT o.id as order_id, o.status, o.created_at, oi.quantity, oi.price, p.name as product_name, u.full_name as customer_name 
                  FROM " . $this->table_items . " oi
                  JOIN " . $this->table_orders . " o ON oi.order_id = o.id
                  JOIN products p ON oi.product_id = p.id
                  JOIN users u ON o.user_id = u.id
                  WHERE oi.seller_id = :seller_id 
                  ORDER BY o.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':seller_id', $seller_id);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    public function updateOrderStatus($order_id, $status) {
        $query = "UPDATE " . $this->table_orders . " SET status = :status WHERE id = :order_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':order_id', $order_id);
        return $stmt->execute();
    }
    public function getAllOrders() {
        $query = "SELECT * FROM " . $this->table_orders . " ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
?>
