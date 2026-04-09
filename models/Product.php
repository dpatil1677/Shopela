<?php
class Product {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    // Get all products
    public function getProducts() {
        $this->db->query('SELECT p.*, 
            (SELECT image_url FROM product_images WHERE product_id = p.id AND is_main = 1 LIMIT 1) as main_image,
            c.name as category_name 
            FROM products p 
            JOIN categories c ON p.category_id = c.id
            ORDER BY p.created_at DESC');
        return $this->db->resultSet();
    }

    // Get products by category slug
    public function getProductsByCategorySlug($slug) {
        $this->db->query('SELECT p.*, 
            (SELECT image_url FROM product_images WHERE product_id = p.id AND is_main = 1 LIMIT 1) as main_image,
            c.name as category_name 
            FROM products p 
            JOIN categories c ON p.category_id = c.id
            WHERE c.slug = :slug
            ORDER BY p.created_at DESC');
        $this->db->bind(':slug', $slug);
        return $this->db->resultSet();
    }

    // Get featured products
    public function getFeaturedProducts($limit = 4) {
        $this->db->query('SELECT p.*, 
            (SELECT image_url FROM product_images WHERE product_id = p.id AND is_main = 1 LIMIT 1) as main_image,
            c.name as category_name 
            FROM products p 
            JOIN categories c ON p.category_id = c.id 
            WHERE p.is_featured = 1 
            ORDER BY p.created_at DESC LIMIT :limit');
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        return $this->db->resultSet();
    }

    // Get trending products
    public function getTrendingProducts($limit = 4) {
        $this->db->query('SELECT p.*, 
            (SELECT image_url FROM product_images WHERE product_id = p.id AND is_main = 1 LIMIT 1) as main_image,
            c.name as category_name 
            FROM products p 
            JOIN categories c ON p.category_id = c.id 
            WHERE p.is_trending = 1 
            ORDER BY p.created_at DESC LIMIT :limit');
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        return $this->db->resultSet();
    }

    // Get a single product
    public function getProductById($id) {
        $this->db->query('SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function getProductImages($id) {
        $this->db->query('SELECT * FROM product_images WHERE product_id = :id ORDER BY is_main DESC');
        $this->db->bind(':id', $id);
        return $this->db->resultSet();
    }
    
    public function getProductVariants($id) {
        $this->db->query('SELECT * FROM product_variants WHERE product_id = :id');
        $this->db->bind(':id', $id);
        return $this->db->resultSet();
    }
}
