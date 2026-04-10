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
        $productModel = $this->model('Product');
        $cartTotal = 0;
        
        foreach ($_SESSION['cart'] as $id => $item) {
            $product = $productModel->getProductById($item['product_id']);
            if ($product) {
                $price = $product->discount_price ? $product->discount_price : $product->price;
                $cartTotal += ($price * $item['quantity']);
            }
        }

        $data = [
            'title' => 'Secure Checkout | Shoepla',
            'cart_items' => $_SESSION['cart'],
            'total' => $cartTotal
        ];

        $this->view('checkout/index', $data);
    }

    public function process() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Check if cart is empty
            if(empty($_SESSION['cart'])) {
                header('Location: ' . URLROOT . '/cart');
                exit;
            }

            $orderModel = $this->model('Order');
            $productModel = $this->model('Product');

            $itemsToProcess = [];
            $total = 0;

            // Fetch real product and price data
            foreach ($_SESSION['cart'] as $item) {
                $product = $productModel->getProductById($item['product_id']);
                if ($product) {
                    $price = $product->discount_price ? $product->discount_price : $product->price;
                    $total += ($price * $item['quantity']);
                    
                    $itemsToProcess[] = [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'price' => $price,
                        'quantity' => $item['quantity'],
                        'color' => $item['color'] ?? 'Default',
                        'size' => $item['size'] ?? 'Default',
                        'variant_id' => $item['variant_id'] ?? null
                    ];
                }
            }

            // Generate unique order number
            $orderNumber = 'SHP-' . strtoupper(substr(uniqid(), -8));

            // Prepare order data
            $orderData = [
                'user_id' => $_SESSION['user_id'],
                'order_number' => $orderNumber,
                'total_amount' => $total,
                'shipping_address' => trim($_POST['address'] ?? 'No address provided'),
                'billing_address' => trim($_POST['address'] ?? 'No address provided'),
                'payment_method' => 'Credit Card', // Default simulated
                'payment_status' => 'completed'   // Simulated successful payment
            ];

            // Create Order
            $orderId = $orderModel->createOrder($orderData);

            if ($orderId) {
                // Add Items
                foreach ($itemsToProcess as $item) {
                    $itemData = [
                        'order_id' => $orderId,
                        'product_id' => $item['product_id'],
                        'product_name' => $item['product_name'],
                        'variant_id' => $item['variant_id'],
                        'size' => $item['size'],
                        'color_name' => $item['color'],
                        'price' => $item['price'],
                        'quantity' => $item['quantity']
                    ];
                    $orderModel->addOrderItem($itemData);
                }

                // Clear cart
                unset($_SESSION['cart']);

                // Success
                $this->view('checkout/success', [
                    'title' => 'Order Completed',
                    'order_number' => $orderNumber
                ]);
            } else {
                die('Something went wrong creating your order.');
            }
        }
    }
}
