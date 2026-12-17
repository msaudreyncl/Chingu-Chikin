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
        $categoryId = (int) ($_GET['category'] ?? 0);
        $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        $storefrontHome = rtrim($requestPath ?: '/', '/') === rtrim(base_url(), '/');
        $categories = Category::getActive();
        $products = Product::getAllByCategory();
        $hasVisibleProducts = false;
        foreach ($products as $product) {
            if (!$categoryId || (int) $product['category_id'] === $categoryId) {
                $hasVisibleProducts = true;
                break;
            }
        }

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
