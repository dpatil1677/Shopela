<?php
class User {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    // Register User
    public function register($data) {
        $this->db->query('INSERT INTO users (first_name, last_name, email, phone, password) VALUES(:first_name, :last_name, :email, :phone, :password)');
        
        $this->db->bind(':first_name', $data['first_name']);
        $this->db->bind(':last_name', $data['last_name']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':phone', $data['phone']);
        $this->db->bind(':password', $data['password']); // Already hashed

        if($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }

    // Login User
    public function login($email, $password) {
        $this->db->query('SELECT * FROM users WHERE email = :email');
        $this->db->bind(':email', $email);

        $row = $this->db->single();

        if ($row) {
            $hashed_password = $row->password;
            if(password_verify($password, $hashed_password)) {
                return $row;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }

    // Find user by email
    public function findUserByEmail($email) {
        $this->db->query('SELECT * FROM users WHERE email = :email');
        $this->db->bind(':email', $email);
        $row = $this->db->single();

        return ($this->db->rowCount() > 0);
    }

    // Find user by phone
    public function findUserByPhone($phone) {
        if(empty($phone)) return false;
        $this->db->query('SELECT * FROM users WHERE phone = :phone');
        $this->db->bind(':phone', $phone);
        $row = $this->db->single();

        return ($this->db->rowCount() > 0);
    }

    // Get all users
    public function getUsers() {
        $this->db->query('SELECT * FROM users ORDER BY created_at DESC');
        return $this->db->resultSet();
    }

    public function countCustomers() {
        $this->db->query('SELECT COUNT(*) as count FROM users WHERE role = "customer"');
        $row = $this->db->single();
        return $row->count;
    }

    // Delete user
    public function deleteUser($id) {
        $this->db->query('DELETE FROM users WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    // Update user role/details
    public function updateUser($data) {
        $this->db->query('UPDATE users SET role = :role, first_name = :first_name, last_name = :last_name, email = :email, phone = :phone WHERE id = :id');
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':role', $data['role']);
        $this->db->bind(':first_name', $data['first_name']);
        $this->db->bind(':last_name', $data['last_name']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':phone', $data['phone']);
        return $this->db->execute();
    }

    public function getRecentUsers($limit = 5) {
        $this->db->query('SELECT * FROM users ORDER BY created_at DESC LIMIT :limit');
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        return $this->db->resultSet();
    }
}
