<?php
/*
 * Base Controller
 * Loads the models and views
 */
class Controller {
    // Load model
    public function model($model) {
        // Require model file
        require_once '../models/' . $model . '.php';

        // Instantiate model
        return new $model();
    }

    // Load view
    public function view($view, $data = []) {
        // Check for view file
        if (file_exists('../views/' . $view . '.php')) {
            if (strpos($view, 'admin/') === 0) {
                require_once '../views/' . $view . '.php';
            } else {
                ob_start();
                require_once '../views/' . $view . '.php';
                $content = ob_get_clean();
                require_once '../views/layouts/main.php';
            }
        } else {
            // View does not exist
            die('View does not exist');
        }
    }
}
