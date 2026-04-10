<?php
class Category {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    // Get all categories
    public function getCategories() {
        $this->db->query('SELECT * FROM categories ORDER BY name ASC');
        return $this->db->resultSet();
    }

    // Get category by ID
    public function getCategoryById($id) {
        $this->db->query('SELECT * FROM categories WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Add category
    public function addCategory($data) {
        $this->db->query('INSERT INTO categories (name, slug) VALUES (:name, :slug)');
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':slug', $data['slug']);
        return $this->db->execute();
    }

    // Update category
    public function updateCategory($data) {
        $this->db->query('UPDATE categories SET name = :name, slug = :slug WHERE id = :id');
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':slug', $data['slug']);
        return $this->db->execute();
    }

    // Delete category
    public function deleteCategory($id) {
        // Note: products associated with this category will be handled by ON DELETE CASCADE in DB
        $this->db->query('DELETE FROM categories WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
