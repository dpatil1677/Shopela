<?php
class CartController extends Controller {
    private $productModel;

    public function __construct() {
        $this->productModel = $this->model('Product');
        
        // Initialize cart session if not set
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    public function index() {
        // Collect detailed product data for each item in the cart session
        $cartItems = [];
        $total = 0;

        foreach ($_SESSION['cart'] as $id => $item) {
            $product = $this->productModel->getProductById($item['product_id']);
            if ($product) {
                $price = $product->discount_price ? $product->discount_price : $product->price;
                $subtotal = $price * $item['quantity'];
                
                // Fetch main image string
                $images = $this->productModel->getProductImages($item['product_id']);
                $main_image = !empty($images) ? $images[0]->image_url : 'https://via.placeholder.com/150';

                $cartItems[] = [
                    'session_key' => $id,
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'brand' => $product->brand,
                    'price' => $price,
                    'quantity' => $item['quantity'],
                    'color' => $item['color'],
                    'size' => $item['size'],
                    'image' => $main_image,
                    'subtotal' => $subtotal
                ];
                $total += $subtotal;
            }
        }

        $data = [
            'title' => 'Your Shopping Cart | Shoepla',
            'cart_items' => $cartItems,
            'total' => $total
        ];

        $this->view('cart/index', $data);
    }

    // Example AJAX Add handler
    public function add() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $product_id = $_POST['product_id'] ?? 0;
            $quantity = $_POST['quantity'] ?? 1;
            $color = $_POST['color'] ?? 'Default';
            $size = $_POST['size'] ?? 'Default';

            $key = $product_id . '_' . md5($color . $size);

            if (isset($_SESSION['cart'][$key])) {
                $_SESSION['cart'][$key]['quantity'] += $quantity;
            } else {
                $_SESSION['cart'][$key] = [
                    'product_id' => $product_id,
                    'quantity' => $quantity,
                    'color' => $color,
                    'size' => $size
                ];
            }

            // Simple cart count calculation
            $count = array_reduce($_SESSION['cart'], function($carry, $item) {
                return $carry + $item['quantity'];
            }, 0);

            echo json_encode(['status' => 'success', 'cart_count' => $count]);
        }
    }
    
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['key'], $_POST['quantity'])) {
            $key = $_POST['key'];
            $qty = (int)$_POST['quantity'];
            if(isset($_SESSION['cart'][$key]) && $qty > 0) {
                $_SESSION['cart'][$key]['quantity'] = $qty;
            }
            // Real app would return updated totals
            header('Location: ' . URLROOT . '/cart');
        }
    }

    public function remove($key) {
        if (isset($_SESSION['cart'][$key])) {
            unset($_SESSION['cart'][$key]);
        }
        header('Location: ' . URLROOT . '/cart');
    }
}
