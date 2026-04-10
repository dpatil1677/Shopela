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
        $productModel = $this->model('Product');
        $orderModel = $this->model('Order');
        $userModel = $this->model('User');

        $data = [
            'title' => 'Dashboard',
            'total_sales' => $orderModel->sumSales(),
            'total_orders' => $orderModel->countOrders(),
            'total_products' => $productModel->countProducts(),
            'total_customers' => $userModel->countCustomers(),
            'recent_orders' => $orderModel->getRecentOrders(5),
            'recent_users' => $userModel->getRecentUsers(5),
            'low_stock' => $productModel->getLowStockProducts(10)
        ];

        $this->view('admin/dashboard', $data);
    }

    public function products($action = null, $id = null) {
        if ($action == 'add') {
            $this->add_product();
            return;
        } elseif ($action == 'edit') {
            $this->edit_product($id);
            return;
        } elseif ($action == 'delete') {
            $this->delete_product($id);
            return;
        }

        $productModel = $this->model('Product');
        $products = $productModel->getProducts();

        $data = [
            'title' => 'Manage Products',
            'products' => $products
        ];

        $this->view('admin/products', $data);
    }

    public function add_product() {
        $productModel = $this->model('Product');
        $categories = $productModel->getCategories();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

            $data = [
                'title' => 'Add New Product',
                'categories' => $categories,
                'category_id' => trim($_POST['category_id']),
                'brand' => trim($_POST['brand']),
                'name' => trim($_POST['name']),
                'slug' => $this->slugify(trim($_POST['name'])),
                'description' => trim($_POST['description']),
                'price' => trim($_POST['price']),
                'stock' => trim($_POST['stock']),
                'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
                'is_trending' => isset($_POST['is_trending']) ? 1 : 0,
                'image_url' => trim($_POST['image_url']),
                'name_err' => '',
                'price_err' => '',
                'category_err' => ''
            ];

            if (empty($data['name'])) $data['name_err'] = 'Please enter product name';
            if (empty($data['price'])) $data['price_err'] = 'Please enter price';
            if (empty($data['category_id'])) $data['category_err'] = 'Please select category';

            if (empty($data['name_err']) && empty($data['price_err']) && empty($data['category_err'])) {
                $productId = $productModel->addProduct($data);
                if ($productId) {
                    if (!empty($data['image_url'])) {
                        $productModel->addProductImage($productId, $data['image_url'], 1);
                    }
                    flash('product_message', 'Product Added Successfully');
                    header('Location: ' . URLROOT . '/admin/products');
                    exit;
                } else {
                    die('Something went wrong');
                }
            } else {
                $this->view('admin/add_product', $data);
            }
        } else {
            $data = [
                'title' => 'Add New Product',
                'categories' => $categories,
                'category_id' => '',
                'brand' => '',
                'name' => '',
                'description' => '',
                'price' => '',
                'stock' => '',
                'is_featured' => 0,
                'is_trending' => 0,
                'image_url' => '',
                'name_err' => '',
                'price_err' => '',
                'category_err' => ''
            ];

            $this->view('admin/add_product', $data);
        }
    }

    public function edit_product($id) {
        $productModel = $this->model('Product');
        $categories = $productModel->getCategories();
        $product = $productModel->getProductById($id);
        $images = $productModel->getProductImages($id);
        $main_image = !empty($images) ? $images[0]->image_url : '';

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

            $data = [
                'id' => $id,
                'title' => 'Edit Product',
                'categories' => $categories,
                'category_id' => trim($_POST['category_id']),
                'brand' => trim($_POST['brand']),
                'name' => trim($_POST['name']),
                'slug' => $this->slugify(trim($_POST['name'])),
                'description' => trim($_POST['description']),
                'price' => trim($_POST['price']),
                'stock' => trim($_POST['stock']),
                'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
                'is_trending' => isset($_POST['is_trending']) ? 1 : 0,
                'image_url' => trim($_POST['image_url']),
                'name_err' => '',
                'price_err' => '',
                'category_err' => ''
            ];

            if (empty($data['name'])) $data['name_err'] = 'Please enter product name';
            if (empty($data['price'])) $data['price_err'] = 'Please enter price';
            if (empty($data['category_id'])) $data['category_err'] = 'Please select category';

            if (empty($data['name_err']) && empty($data['price_err']) && empty($data['category_err'])) {
                if ($productModel->updateProduct($data)) {
                    if ($data['image_url'] !== $main_image) {
                        $productModel->deleteProductImages($id);
                        if (!empty($data['image_url'])) {
                            $productModel->addProductImage($id, $data['image_url'], 1);
                        }
                    }
                    flash('product_message', 'Product Updated Successfully');
                    header('Location: ' . URLROOT . '/admin/products');
                    exit;
                } else {
                    die('Something went wrong');
                }
            } else {
                $this->view('admin/edit_product', $data);
            }
        } else {
            $data = [
                'id' => $id,
                'title' => 'Edit Product',
                'categories' => $categories,
                'category_id' => $product->category_id,
                'brand' => $product->brand,
                'name' => $product->name,
                'description' => $product->description,
                'price' => $product->price,
                'stock' => $product->stock,
                'is_featured' => $product->is_featured,
                'is_trending' => $product->is_trending,
                'image_url' => $main_image,
                'name_err' => '',
                'price_err' => '',
                'category_err' => ''
            ];

            $this->view('admin/edit_product', $data);
        }
    }

    public function delete_product($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $productModel = $this->model('Product');
            if ($productModel->deleteProduct($id)) {
                flash('product_message', 'Product Removed');
                header('Location: ' . URLROOT . '/admin/products');
                exit;
            } else {
                die('Something went wrong');
            }
        } else {
            header('Location: ' . URLROOT . '/admin/products');
            exit;
        }
    }

    public function orders() {
        $orderModel = $this->model('Order');
        $orders = $orderModel->getOrders();

        $data = [
            'title' => 'Manage Orders',
            'orders' => $orders
        ];

        $this->view('admin/orders', $data);
    }

    public function order_details($id) {
        $orderModel = $this->model('Order');
        $order = $orderModel->getOrderById($id);
        $items = $orderModel->getOrderItems($id);

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $status = $_POST['status'];
            if ($orderModel->updateStatus($id, $status)) {
                flash('order_message', 'Order Status Updated');
            }
            header('Location: ' . URLROOT . '/admin/order_details/' . $id);
            exit;
        }

        $data = [
            'title' => 'Order Details',
            'order' => $order,
            'items' => $items
        ];

        $this->view('admin/order_details', $data);
    }

    public function users($action = null, $id = null) {
        if ($action == 'add') {
            $this->add_user();
            return;
        } elseif ($action == 'delete') {
            $this->delete_user($id);
            return;
        }

        $userModel = $this->model('User');
        $users = $userModel->getUsers();

        $data = [
            'title' => 'Manage Users',
            'users' => $users
        ];

        $this->view('admin/users', $data);
    }

    public function add_user() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

            $data = [
                'title' => 'Add New User',
                'first_name' => trim($_POST['first_name']),
                'last_name' => trim($_POST['last_name']),
                'email' => trim($_POST['email']),
                'phone' => trim($_POST['phone']),
                'password' => trim($_POST['password']),
                'role' => trim($_POST['role']),
                'first_name_err' => '',
                'email_err' => '',
                'password_err' => ''
            ];

            if (empty($data['first_name'])) $data['first_name_err'] = 'Please enter first name';
            if (empty($data['email'])) {
                $data['email_err'] = 'Please enter email';
            } else {
                $userModel = $this->model('User');
                if ($userModel->findUserByEmail($data['email'])) {
                    $data['email_err'] = 'Email is already taken';
                }
            }
            if (empty($data['password'])) $data['password_err'] = 'Please enter password';

            if (empty($data['first_name_err']) && empty($data['email_err']) && empty($data['password_err'])) {
                $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
                $userModel = $this->model('User');
                // We'll need a specialized method or modify register to accept role
                // For now, let's assume we can pass role in a new method or use a generic one
                // I'll add a proper SQL execution here or in model
                $db = new Database();
                $db->query('INSERT INTO users (first_name, last_name, email, phone, password, role) VALUES(:first_name, :last_name, :email, :phone, :password, :role)');
                $db->bind(':first_name', $data['first_name']);
                $db->bind(':last_name', $data['last_name']);
                $db->bind(':email', $data['email']);
                $db->bind(':phone', $data['phone']);
                $db->bind(':password', $data['password']);
                $db->bind(':role', $data['role']);

                if ($db->execute()) {
                    flash('user_message', 'User Created Successfully');
                    header('Location: ' . URLROOT . '/admin/users');
                    exit;
                } else {
                    die('Something went wrong');
                }
            } else {
                $this->view('admin/add_user', $data);
            }
        } else {
            $data = [
                'title' => 'Add New User',
                'first_name' => '',
                'last_name' => '',
                'email' => '',
                'phone' => '',
                'password' => '',
                'role' => 'customer',
                'first_name_err' => '',
                'email_err' => '',
                'password_err' => ''
            ];

            $this->view('admin/add_user', $data);
        }
    }

    public function delete_user($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if ($id == $_SESSION['user_id']) {
                flash('user_message', 'You cannot delete yourself!', 'alert alert-danger');
            } else {
                $userModel = $this->model('User');
                if ($userModel->deleteUser($id)) {
                    flash('user_message', 'User Removed');
                } else {
                    die('Something went wrong');
                }
            }
            header('Location: ' . URLROOT . '/admin/users');
            exit;
        } else {
            header('Location: ' . URLROOT . '/admin/users');
            exit;
        }
    }

    public function categories($action = null, $id = null) {
        if ($action == 'add') {
            $this->add_category();
            return;
        } elseif ($action == 'edit') {
            $this->edit_category($id);
            return;
        } elseif ($action == 'delete') {
            $this->delete_category($id);
            return;
        }

        $categoryModel = $this->model('Category');
        $categories = $categoryModel->getCategories();

        $data = [
            'title' => 'Manage Categories',
            'categories' => $categories
        ];

        $this->view('admin/categories', $data);
    }

    public function add_category() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

            $data = [
                'title' => 'Add Category',
                'name' => trim($_POST['name']),
                'slug' => $this->slugify(trim($_POST['name'])),
                'name_err' => ''
            ];

            if (empty($data['name'])) $data['name_err'] = 'Please enter category name';

            if (empty($data['name_err'])) {
                $categoryModel = $this->model('Category');
                if ($categoryModel->addCategory($data)) {
                    flash('category_message', 'Category Added');
                    header('Location: ' . URLROOT . '/admin/categories');
                    exit;
                } else {
                    die('Something went wrong');
                }
            } else {
                $this->view('admin/add_category', $data);
            }
        } else {
            $data = [
                'title' => 'Add Category',
                'name' => '',
                'name_err' => ''
            ];

            $this->view('admin/add_category', $data);
        }
    }

    public function edit_category($id) {
        $categoryModel = $this->model('Category');
        $category = $categoryModel->getCategoryById($id);

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

            $data = [
                'id' => $id,
                'title' => 'Edit Category',
                'name' => trim($_POST['name']),
                'slug' => $this->slugify(trim($_POST['name'])),
                'name_err' => ''
            ];

            if (empty($data['name'])) $data['name_err'] = 'Please enter category name';

            if (empty($data['name_err'])) {
                if ($categoryModel->updateCategory($data)) {
                    flash('category_message', 'Category Updated');
                    header('Location: ' . URLROOT . '/admin/categories');
                    exit;
                } else {
                    die('Something went wrong');
                }
            } else {
                $this->view('admin/edit_category', $data);
            }
        } else {
            $data = [
                'id' => $id,
                'title' => 'Edit Category',
                'name' => $category->name,
                'name_err' => ''
            ];

            $this->view('admin/edit_category', $data);
        }
    }

    public function delete_category($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $categoryModel = $this->model('Category');
            if ($categoryModel->deleteCategory($id)) {
                flash('category_message', 'Category Removed');
            } else {
                die('Something went wrong');
            }
            header('Location: ' . URLROOT . '/admin/categories');
            exit;
        } else {
            header('Location: ' . URLROOT . '/admin/categories');
            exit;
        }
    }

    private function slugify($text) {
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);
        if (function_exists('iconv')) {
            $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
        }
        $text = preg_replace('~[^-\w]+~', '', $text);
        $text = trim($text, '-');
        $text = preg_replace('~-+~', '-', $text);
        $text = strtolower($text);
        if (empty($text)) return 'n-a';
        return $text;
    }
}
