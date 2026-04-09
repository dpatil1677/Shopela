<?php
class CheckoutController extends Controller {
    public function __construct() {
        // Enforce Login for Checkout
        if(!isLoggedIn()) {
            flash('login_req', 'Please log in to proceed to checkout', 'alert alert-info');
            header('Location: ' . URLROOT . '/auth/login');
        }

        // Check if cart is empty
        if(empty($_SESSION['cart'])) {
            header('Location: ' . URLROOT . '/cart');
        }
    }

    public function index() {
        $cartTotal = array_reduce($_SESSION['cart'], function($carry, $item) {
            // Hardcoding price lookup inside reduce is inefficient, simplified for example
            return $carry + ($item['quantity'] * 100); 
        }, 0); // Simplified calculation

        $data = [
            'title' => 'Secure Checkout | Shoepla',
            'cart_items' => $_SESSION['cart'],
            'total' => $cartTotal
        ];

        $this->view('checkout/index', $data);
    }

    public function process() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Simulate Payment Processing and Order Creation
            
            // Clear cart
            unset($_SESSION['cart']);

            // Redirect to success
            $this->view('checkout/success', ['title' => 'Order Completed']);
        }
    }
}
