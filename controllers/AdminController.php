<?php
class AdminController extends Controller {
    public function __construct() {
        // Enforce Admin Access
        if(!isLoggedIn() || $_SESSION['user_role'] !== 'admin') {
            flash('access_denied', 'You do not have permission to view that page', 'alert alert-danger');
            header('Location: ' . URLROOT . '/auth/login');
            exit;
        }
    }

    public function index() {
        // Fetch pseudo data for dashboard since models may not all be populated
        $data = [
            'title' => 'Dashboard',
            'total_sales' => 12450.00,
            'total_orders' => 145,
            'total_products' => 84,
            'total_customers' => 412,
            'recent_orders' => [
                (object)['order_number' => 'SHP-98432', 'customer' => 'John Doe', 'date' => '2026-03-30', 'total' => 240.00, 'status' => 'pending'],
                (object)['order_number' => 'SHP-84311', 'customer' => 'Alice Smith', 'date' => '2026-03-29', 'total' => 115.50, 'status' => 'completed'],
                (object)['order_number' => 'SHP-77299', 'customer' => 'Bob Johnson', 'date' => '2026-03-28', 'total' => 310.00, 'status' => 'completed'],
                (object)['order_number' => 'SHP-76501', 'customer' => 'Emma Davis', 'date' => '2026-03-27', 'total' => 180.00, 'status' => 'cancelled'],
            ]
        ];

        $this->view('admin/dashboard', $data);
    }

    public function products() {
        // We can use the ProductModel here
        $productModel = $this->model('Product');
        $products = $productModel->getProducts();

        $data = [
            'title' => 'Manage Products',
            'products' => $products
        ];

        $this->view('admin/products', $data);
    }
}
