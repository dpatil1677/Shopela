<?php
class HomeController extends Controller {
    private $productModel;

    public function __construct() {
        $this->productModel = $this->model('Product');
    }

    public function index() {
        $featuredProducts = $this->productModel->getFeaturedProducts(4);
        $trendingProducts = $this->productModel->getTrendingProducts(8);

        $data = [
            'title' => 'Welcome to Shoepla | Step Into The Future',
            'featured' => $featuredProducts,
            'trending' => $trendingProducts
        ];

        $this->view('home/index', $data);
    }
}
