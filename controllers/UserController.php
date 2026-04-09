<?php
class UserController extends Controller {
    public function __construct() {
        if(!isLoggedIn()) {
            flash('login_req', 'Please log in to view your profile', 'alert alert-info');
            header('Location: ' . URLROOT . '/auth/login');
            exit;
        }
    }

    public function profile() {
        $data = [
            'title' => 'My Profile | Shoepla',
            // User Data would be fetched from UserModel
            'user' => (object)[
                'first_name' => explode(' ', $_SESSION['user_name'])[0],
                'last_name' => explode(' ', $_SESSION['user_name'])[1] ?? '',
                'email' => $_SESSION['user_email'],
                'phone' => '+1 (555) 019-2048'
            ]
        ];

        $this->view('user/profile', $data);
    }

    public function orders() {
        $data = [
            'title' => 'My Orders | Shoepla',
            // Dummy orders
            'orders' => [
                (object)['order_number' => 'SHP-10023', 'date' => '2026-03-25', 'total' => 295.50, 'status' => 'delivered'],
                (object)['order_number' => 'SHP-10492', 'date' => '2026-03-29', 'total' => 140.00, 'status' => 'processing']
            ]
        ];

        $this->view('user/orders', $data);
    }
}
