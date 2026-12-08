<?php
/**
 * controllers/MenuController.php
 */

require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/ProductVariant.php';
require_once __DIR__ . '/../models/Flavor.php';

class MenuController
{
    /**
     * GET /menu  (also the homepage at /)
     * Optional: ?category=N to filter by category.
     */
    public function index(): void
    {
        $categoryId = isset($_GET['category']) ? (int) $_GET['category'] : null;
        $categories = Category::getActive();
        $products   = Product::getAllByCategory($categoryId);

        require __DIR__ . '/../views/menu/index.php';
    }

    /**
     * GET /menu/product?id=N
     */
    public function product(): void
    {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        if ($id <= 0) {
            http_response_code(404);
            require __DIR__ . '/../views/errors/404.php';
            return;
        }

        $product = Product::findById($id);
        if (!$product) {
            http_response_code(404);
            require __DIR__ . '/../views/errors/404.php';
            return;
        }

        $flavors = Flavor::getByProductId($id);

        require __DIR__ . '/../views/menu/product.php';
    }
}
