<?php
class ProductModel {
    private $conn;
    private $table_name = "products";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($seller_id, $name, $description, $price, $stock_quantity, $category_id, $image_url = null) {
        $query = "INSERT INTO " . $this->table_name . " 
                  (seller_id, name, description, price, stock_quantity, category_id, image_url) 
                  VALUES (:seller_id, :name, :description, :price, :stock_quantity, :category_id, :image_url)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':seller_id', $seller_id);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':stock_quantity', $stock_quantity);
        $stmt->bindParam(':category_id', $category_id);
        $stmt->bindParam(':image_url', $image_url);

        if($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    public function getAll() {
        $query = "SELECT p.*, c.name as category_name, u.full_name as seller_name 
                  FROM " . $this->table_name . " p 
                  LEFT JOIN categories c ON p.category_id = c.id 
                  LEFT JOIN users u ON p.seller_id = u.id
                  ORDER BY p.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $query = "SELECT p.*, c.name as category_name, u.full_name as seller_name 
                  FROM " . $this->table_name . " p 
                  LEFT JOIN categories c ON p.category_id = c.id 
                  LEFT JOIN users u ON p.seller_id = u.id 
                  WHERE p.id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        return $stmt->fetch();
    }

    public function getBySeller($seller_id) {
        $query = "SELECT p.*, c.name as category_name 
                  FROM " . $this->table_name . " p 
                  LEFT JOIN categories c ON p.category_id = c.id 
                  WHERE p.seller_id = :seller_id 
                  ORDER BY p.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':seller_id', $seller_id);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    // Returns a small, factual catalog slice for the AI assistant. The model
    // receives these rows as context; it never queries the database itself.
    public function searchForChat($search, $limit = 8) {
        $limit = max(1, min((int)$limit, 12));
        $terms = preg_split('/\s+/', trim($search));
        $terms = array_filter($terms, function ($term) {
            return mb_strlen($term) >= 2;
        });

        $conditions = [];
        $params = [];
        foreach (array_slice($terms, 0, 6) as $index => $term) {
            $key = ':term' . $index;
            $conditions[] = "(p.name LIKE $key OR p.description LIKE $key OR c.name LIKE $key)";
            $params[$key] = '%' . $term . '%';
        }

        $filters = [];
        $lowerSearch = mb_strtolower($search);
        if (preg_match('/(?:between|from)\s*\$?([0-9]+(?:\.[0-9]{1,2})?)\s*(?:and|to|-)\s*\$?([0-9]+(?:\.[0-9]{1,2})?)/i', $search, $priceRange)) {
            $filters[] = 'p.price BETWEEN :min_price AND :max_price';
            $params[':min_price'] = (float)$priceRange[1];
            $params[':max_price'] = (float)$priceRange[2];
        } elseif (preg_match('/(?:under|below|less than|up to|max(?:imum)?|within)\s*\$?([0-9]+(?:\.[0-9]{1,2})?)/i', $search, $maximumPrice)) {
            $filters[] = 'p.price <= :max_price';
            $params[':max_price'] = (float)$maximumPrice[1];
        }
        if (strpos($lowerSearch, 'out of stock') !== false || strpos($lowerSearch, 'unavailable') !== false) {
            $filters[] = 'p.stock_quantity <= 0';
        } elseif (strpos($lowerSearch, 'in stock') !== false || strpos($lowerSearch, 'available') !== false) {
            $filters[] = 'p.stock_quantity > 0';
        }

        $query = "SELECT p.id, p.name, p.description, p.price, p.stock_quantity, c.name AS category_name
                  FROM " . $this->table_name . " p
                  LEFT JOIN categories c ON p.category_id = c.id";
        if (!empty($conditions) || !empty($filters)) {
            $where = [];
            if (!empty($conditions)) {
                $where[] = '(' . implode(' OR ', $conditions) . ')';
            }
            $query .= ' WHERE ' . implode(' AND ', array_merge($where, $filters));
        }
        $query .= " ORDER BY (p.stock_quantity > 0) DESC, p.created_at DESC LIMIT $limit";

        $stmt = $this->conn->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function update($id, $name, $description, $price, $stock_quantity, $category_id, $image_url) {
        $query = "UPDATE " . $this->table_name . " 
                  SET name = :name, description = :description, price = :price, 
                      stock_quantity = :stock_quantity, category_id = :category_id, image_url = :image_url 
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':stock_quantity', $stock_quantity);
        $stmt->bindParam(':category_id', $category_id);
        $stmt->bindParam(':image_url', $image_url);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
?>
