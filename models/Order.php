<?php
class Order {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    // Get all orders
    public function getOrders() {
        $this->db->query('SELECT o.*, u.first_name, u.last_name 
            FROM orders o 
            LEFT JOIN users u ON o.user_id = u.id 
            ORDER BY o.created_at DESC');
        return $this->db->resultSet();
    }

    // Get order by ID
    public function getOrderById($id) {
        $this->db->query('SELECT o.*, u.first_name, u.last_name, u.email, u.phone 
            FROM orders o 
            LEFT JOIN users u ON o.user_id = u.id 
            WHERE o.id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Get order items
    public function getOrderItems($orderId) {
        $this->db->query('SELECT * FROM order_items WHERE order_id = :order_id');
        $this->db->bind(':order_id', $orderId);
        return $this->db->resultSet();
    }

    // Update order status
    public function updateStatus($id, $status) {
        $this->db->query('UPDATE orders SET status = :status WHERE id = :id');
        $this->db->bind(':id', $id);
        $this->db->bind(':status', $status);
        return $this->db->execute();
    }

    public function getRecentOrders($limit = 5) {
        $this->db->query('SELECT o.*, u.first_name, u.last_name 
            FROM orders o 
            LEFT JOIN users u ON o.user_id = u.id 
            ORDER BY o.created_at DESC LIMIT :limit');
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        return $this->db->resultSet();
    }

    public function countOrders() {
        $this->db->query('SELECT COUNT(*) as count FROM orders');
        $row = $this->db->single();
        return $row->count;
    }

    public function sumSales() {
        $this->db->query('SELECT SUM(total_amount) as total FROM orders WHERE status != "cancelled"');
        $row = $this->db->single();
        return $row->total ?? 0;
    }

    // Create a new order
    public function createOrder($data) {
        $this->db->query('INSERT INTO orders (user_id, order_number, total_amount, shipping_address, billing_address, payment_method, payment_status) 
            VALUES (:user_id, :order_number, :total_amount, :shipping_address, :billing_address, :payment_method, :payment_status)');
        
        $this->db->bind(':user_id', $data['user_id']);
        $this->db->bind(':order_number', $data['order_number']);
        $this->db->bind(':total_amount', $data['total_amount']);
        $this->db->bind(':shipping_address', $data['shipping_address']);
        $this->db->bind(':billing_address', $data['billing_address']);
        $this->db->bind(':payment_method', $data['payment_method']);
        $this->db->bind(':payment_status', $data['payment_status']);

        if($this->db->execute()) {
            return $this->db->lastInsertId();
        } else {
            return false;
        }
    }

    // Add order item
    public function addOrderItem($data) {
        $this->db->query('INSERT INTO order_items (order_id, product_id, product_name, variant_id, size, color_name, price, quantity) 
            VALUES (:order_id, :product_id, :product_name, :variant_id, :size, :color_name, :price, :quantity)');
        
        $this->db->bind(':order_id', $data['order_id']);
        $this->db->bind(':product_id', $data['product_id']);
        $this->db->bind(':product_name', $data['product_name']);
        $this->db->bind(':variant_id', $data['variant_id']);
        $this->db->bind(':size', $data['size']);
        $this->db->bind(':color_name', $data['color_name']);
        $this->db->bind(':price', $data['price']);
        $this->db->bind(':quantity', $data['quantity']);

        return $this->db->execute();
    }

    // Get orders by user ID
    public function getOrdersByUser($userId) {
        $this->db->query('SELECT * FROM orders WHERE user_id = :user_id ORDER BY created_at DESC');
        $this->db->bind(':user_id', $userId);
        return $this->db->resultSet();
    }
}
