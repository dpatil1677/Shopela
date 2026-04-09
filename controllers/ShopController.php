<?php
class ShopController extends Controller {
    private $productModel;

    public function __construct() {
        $this->productModel = $this->model('Product');
    }

    public function index() {
        // In a real application, we would handle $_GET parameters here for filtering and pagination
        $products = $this->productModel->getProducts();

        $data = [
            'title' => 'Shop All Shoes | Shoepla',
            'products' => $products,
            // dummy filter data for UI
            'categories' => ['Men', 'Women', 'Kids', 'Unisex'],
            'brands' => ['Nike', 'Adidas', 'Puma', 'Reebok', 'New Balance']
        ];

        $this->view('shop/index', $data);
    }

    public function category($slug) {
        // Fetch products by specific category slug
        $products = $this->productModel->getProductsByCategorySlug($slug);
        
        $data = [
            'title' => ucfirst($slug) . ' Shoes | Shoepla',
            'products' => $products,
            'categories' => ['Men', 'Women', 'Kids', 'Unisex'],
            'brands' => ['Nike', 'Adidas', 'Puma', 'Reebok', 'New Balance']
        ];

        $this->view('shop/index', $data);
    }

    public function show($id) {
        $product = $this->productModel->getProductById($id);
        if(!$product) {
            header('Location: ' . URLROOT . '/shop');
            exit;
        }

        $images = $this->productModel->getProductImages($id);
        $variants = $this->productModel->getProductVariants($id);
        
        // Also fetch related products
        $related = $this->productModel->getFeaturedProducts(4);

        $data = [
            'title' => $product->name . ' | Shoepla',
            'product' => $product,
            'images' => $images,
            'variants' => $variants,
            'related' => $related
        ];

        $this->view('shop/show', $data);
    }
}
