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

    // Get all categories
    public function getCategories() {
        $this->db->query('SELECT * FROM categories ORDER BY name ASC');
        return $this->db->resultSet();
    }

    // Add product
    public function addProduct($data) {
        $this->db->query('INSERT INTO products (category_id, brand, name, slug, description, price, stock, is_featured, is_trending) VALUES (:category_id, :brand, :name, :slug, :description, :price, :stock, :is_featured, :is_trending)');
        $this->db->bind(':category_id', $data['category_id']);
        $this->db->bind(':brand', $data['brand']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':slug', $data['slug']);
        $this->db->bind(':description', $data['description']);
        $this->db->bind(':price', $data['price']);
        $this->db->bind(':stock', $data['stock']);
        $this->db->bind(':is_featured', $data['is_featured']);
        $this->db->bind(':is_trending', $data['is_trending']);

        if($this->db->execute()) {
            return $this->db->lastInsertId();
        } else {
            return false;
        }
    }

    // Update product
    public function updateProduct($data) {
        $this->db->query('UPDATE products SET category_id = :category_id, brand = :brand, name = :name, slug = :slug, description = :description, price = :price, stock = :stock, is_featured = :is_featured, is_trending = :is_trending WHERE id = :id');
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':category_id', $data['category_id']);
        $this->db->bind(':brand', $data['brand']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':slug', $data['slug']);
        $this->db->bind(':description', $data['description']);
        $this->db->bind(':price', $data['price']);
        $this->db->bind(':stock', $data['stock']);
        $this->db->bind(':is_featured', $data['is_featured']);
        $this->db->bind(':is_trending', $data['is_trending']);

        return $this->db->execute();
    }

    // Delete product
    public function deleteProduct($id) {
        $this->db->query('DELETE FROM products WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    // Add product image
    public function addProductImage($productId, $imageUrl, $isMain = 0) {
        $this->db->query('INSERT INTO product_images (product_id, image_url, is_main) VALUES (:product_id, :image_url, :is_main)');
        $this->db->bind(':product_id', $productId);
        $this->db->bind(':image_url', $imageUrl);
        $this->db->bind(':is_main', $isMain);
        return $this->db->execute();
    }

    // Delete all images for a product
    public function deleteProductImages($productId) {
        $this->db->query('DELETE FROM product_images WHERE product_id = :productId');
        $this->db->bind(':productId', $productId);
        return $this->db->execute();
    }

    public function countProducts() {
        $this->db->query('SELECT COUNT(*) as count FROM products');
        $row = $this->db->single();
        return $row->count;
    }

    public function getLowStockProducts($threshold = 10) {
        $this->db->query('SELECT * FROM products WHERE stock <= :threshold ORDER BY stock ASC');
        $this->db->bind(':threshold', $threshold, PDO::PARAM_INT);
        return $this->db->resultSet();
    }
}
