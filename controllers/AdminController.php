<?php
/**
 * controllers/AdminController.php
 */

require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/ProductVariant.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../helpers/upload.php';

require_once __DIR__ . '/../models/Payment.php';

class AdminController
{
    // ── Dashboard ─────────────────────────────────────────────────

    public function index(): void
    {
        Auth::requireRole('admin');
        $this->dashboard();
    }

    public function dashboard(): void
    {
        Auth::requireRole('admin');
        $today = date('Y-m-d');
        $weekStart = date('Y-m-d', strtotime('-6 days'));
        $summary = Order::getSummary($today, $today);
        $products = Product::getAll();
        $queue = array_merge(
            Order::getAllWithFilters(['status' => 'pending']),
            Order::getAllWithFilters(['status' => 'preparing']),
            Order::getAllWithFilters(['status' => 'ready'])
        );
        usort($queue, static fn (array $a, array $b): int =>
            [$a['created_at'], $a['order_id']] <=> [$b['created_at'], $b['order_id']]
        );
        $weeklyTrend = Order::getWeeklyTrend(6);
        if ($weeklyTrend) {
            $revenueByDay = array_column($weeklyTrend, 'revenue', 'day');
            $weeklyTrend = [];
            for ($offset = 6; $offset >= 0; $offset--) {
                $day = date('Y-m-d', strtotime("-{$offset} days"));
                $weeklyTrend[] = ['day' => $day, 'revenue' => $revenueByDay[$day] ?? 0];
            }
        }
        $topProducts = Order::getTopProducts($weekStart, $today, 5);

        require __DIR__ . '/../views/admin/dashboard.php';
    }

    // ── CATEGORIES ────────────────────────────────────────────────

    public function categories(): void
    {
        Auth::requireRole('admin');
        $categories = Category::getAll();
        require __DIR__ . '/../views/admin/categories/index.php';
    }

    public function categoriesCreate(): void
    {
        Auth::requireRole('admin');
        require __DIR__ . '/../views/admin/categories/create.php';
    }

    public function categoriesStore(): void
    {
        Auth::requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(base_url('admin/categories'));
        }
        $this->validateForm('categories', 'admin/categories/create');

        $imagePath = null;
        if (!empty($_FILES['image']['name'])) {
            $upload = handleImageUpload($_FILES['image'], 'public/assets/images/categories');
            if (!$upload['success']) {
                $_SESSION['_form_errors'] = ['image' => $upload['error']];
                flash('error', $upload['error']);
                redirect(base_url('admin/categories/create'));
            }
            $imagePath = $upload['path'];
        }

        Category::create([
            'name'          => trim($_POST['name'] ?? ''),
            'description'   => trim($_POST['description'] ?? '') ?: null,
            'image_path'    => $imagePath,
            'display_order' => (int) ($_POST['display_order'] ?? 0),
            'is_active'     => isset($_POST['is_active']) ? 1 : 0,
        ]);

        flash('success', 'Category created.');
        redirect(base_url('admin/categories'));
    }

    public function categoriesEdit(): void
    {
        Auth::requireRole('admin');
        $id       = (int) ($_GET['id'] ?? 0);
        $category = Category::findById($id);
        if (!$category) {
            flash('error', 'Category not found.');
            redirect(base_url('admin/categories'));
        }
        require __DIR__ . '/../views/admin/categories/edit.php';
    }

    public function categoriesUpdate(): void
    {
        Auth::requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(base_url('admin/categories'));
        }
        $this->validateForm('categories', 'admin/categories/' . (int) ($_POST['category_id'] ?? $_GET['id'] ?? 0) . '/edit');

        $id       = (int) ($_POST['category_id'] ?? $_GET['id'] ?? 0);
        $category = Category::findById($id);
        if (!$category) {
            flash('error', 'Category not found.');
            redirect(base_url('admin/categories'));
        }

        $imagePath = $category['image_path'];
        if (!empty($_FILES['image']['name'])) {
            $upload = handleImageUpload($_FILES['image'], 'public/assets/images/categories');
            if (!$upload['success']) {
                $_SESSION['_form_errors'] = ['image' => $upload['error']];
                flash('error', $upload['error']);
                redirect(base_url('admin/categories/' . $id . '/edit'));
            }
            $imagePath = $upload['path'];
        }

        Category::update($id, [
            'name'          => trim($_POST['name'] ?? ''),
            'description'   => trim($_POST['description'] ?? '') ?: null,
            'image_path'    => $imagePath,
            'display_order' => (int) ($_POST['display_order'] ?? 0),
            'is_active'     => isset($_POST['is_active']) ? 1 : 0,
        ]);

        flash('success', 'Category updated.');
        redirect(base_url('admin/categories'));
    }

    public function categoriesDestroy(): void
    {
        Auth::requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(base_url('admin/categories'));
        }
        $id = (int) ($_POST['category_id'] ?? 0);
        Category::softDelete($id);
        flash('success', 'Category deactivated.');
        redirect(base_url('admin/categories'));
    }

    // ── PRODUCTS ──────────────────────────────────────────────────

    public function products(): void
    {
        Auth::requireRole('admin');
        $products   = Product::getAll();
        $categories = Category::getAll();
        require __DIR__ . '/../views/admin/products/index.php';
    }

    public function productsCreate(): void
    {
        Auth::requireRole('admin');
        $categories = Category::getAll();
        require __DIR__ . '/../views/admin/products/create.php';
    }

    public function productsStore(): void
    {
        Auth::requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(base_url('admin/products'));
        }
        $this->validateForm('products', 'admin/products/create');

        $imagePath = 'public/assets/images/placeholder.jpg';
        if (!empty($_FILES['image']['name'])) {
            $upload = handleImageUpload($_FILES['image'], 'public/assets/images/products');
            if (!$upload['success']) {
                $_SESSION['_form_errors'] = ['image' => $upload['error']];
                flash('error', $upload['error']);
                redirect(base_url('admin/products/create'));
            }
            $imagePath = $upload['path'];
        }

        $productId = Product::create([
            'category_id'  => (int) ($_POST['category_id'] ?? 0),
            'name'         => trim($_POST['name'] ?? ''),
            'description'  => trim($_POST['description'] ?? '') ?: null,
            'image_path'   => $imagePath,
            'is_available' => isset($_POST['is_available']) ? 1 : 0,
        ]);

        flash('success', 'Product created.');
        redirect(base_url('admin/products/' . $productId . '/edit'));
    }

    public function productsEdit(): void
    {
        Auth::requireRole('admin');
        $id = (int) ($_GET['id'] ?? 0);
        $product = Product::findById($id);
        if (!$product) {
            flash('error', 'Product not found.');
            redirect(base_url('admin/products'));
        }
        $product['variants'] = ProductVariant::getAllByProductId($id);
        $categories = Category::getAll();
        require __DIR__ . '/../views/admin/products/edit.php';
    }

    public function productsUpdate(): void
    {
        Auth::requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(base_url('admin/products'));
        }
        $this->validateForm('products', 'admin/products/' . (int) ($_POST['product_id'] ?? $_GET['id'] ?? 0) . '/edit');

        $id      = (int) ($_POST['product_id'] ?? $_GET['id'] ?? 0);
        $product = Product::findById($id);
        if (!$product) {
            flash('error', 'Product not found.');
            redirect(base_url('admin/products'));
        }

        $imagePath = $product['image_path'];
        if (!empty($_FILES['image']['name'])) {
            $upload = handleImageUpload($_FILES['image'], 'public/assets/images/products');
            if (!$upload['success']) {
                $_SESSION['_form_errors'] = ['image' => $upload['error']];
                flash('error', $upload['error']);
                redirect(base_url('admin/products/' . $id . '/edit'));
            }
            $imagePath = $upload['path'];
        }

        Product::update($id, [
            'category_id'  => (int) ($_POST['category_id'] ?? 0),
            'name'         => trim($_POST['name'] ?? ''),
            'description'  => trim($_POST['description'] ?? '') ?: null,
            'image_path'   => $imagePath,
            'is_available' => isset($_POST['is_available']) ? 1 : 0,
        ]);

        flash('success', 'Product updated.');
        redirect(base_url('admin/products/' . $id . '/edit'));
    }

    public function productsDeactivate(): void
    {
        Auth::requireRole('admin');
        $id = (int) ($_POST['product_id'] ?? 0);
        Product::deactivate($id);
        flash('success', 'Product deactivated.');
        redirect(base_url('admin/products'));
    }

    public function productsDelete(): void
    {
        Auth::requireRole('admin');
        $product = Product::findById((int) ($_GET['id'] ?? 0));
        if (!$product) {
            flash('error', 'Product not found.');
            redirect(base_url('admin/products'));
        }
        require __DIR__ . '/../views/admin/products/delete.php';
    }

    public function productsDestroy(): void
    {
        Auth::requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(base_url('admin/products'));
        }
        $id = (int) ($_POST['product_id'] ?? 0);
        $admin = Auth::user();
        $account = (new User())->findByEmail($admin['email']);
        $password = $_POST['password'] ?? '';
        if (!$account || (int) $account['user_id'] !== (int) $admin['user_id']
            || $account['role'] !== 'admin' || !$account['is_active']
            || $password === '' || !password_verify($password, $account['password_hash'])) {
            flash('error', 'Enter your current administrator password to delete this product.');
            redirect(base_url('admin/products/' . $id . '/delete'));
        }

        try {
            if (Product::delete($id)) {
                flash('success', 'Product deleted.');
            } else {
                flash('error', 'Product not found.');
            }
        } catch (PDOException $error) {
            if ((int) ($error->errorInfo[1] ?? 0) !== 1451) {
                throw $error;
            }
            flash('error', 'This product appears in order history. Mark it unavailable to remove it from the menu.');
            redirect(base_url('admin/products/' . $id . '/edit'));
        }
        redirect(base_url('admin/products'));
    }

    // ── VARIANTS ──────────────────────────────────────────────────

    public function variantsStore(): void
    {
        Auth::requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(base_url('admin/products'));
        }
        $this->validateForm('variants', 'admin/products/' . (int) ($_POST['product_id'] ?? 0) . '/edit');

        $productId = (int) ($_POST['product_id'] ?? 0);
        ProductVariant::create([
            'product_id'   => $productId,
            'label'        => trim($_POST['label'] ?? ''),
            'piece_count'  => (int) ($_POST['piece_count'] ?? 0),
            'base_price'   => (float) ($_POST['base_price'] ?? 0),
            'is_available' => isset($_POST['is_available']) ? 1 : 0,
        ]);

        flash('success', 'Variant added.');
        redirect(base_url('admin/products/' . $productId . '/edit'));
    }

    public function variantsUpdate(): void
    {
        Auth::requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(base_url('admin/products'));
        }
        $this->validateForm('variants', 'admin/products/' . (int) ($_POST['product_id'] ?? 0) . '/edit');

        $variantId = (int) ($_POST['variant_id'] ?? 0);
        $productId = (int) ($_POST['product_id'] ?? 0);
        ProductVariant::update($variantId, [
            'label'        => trim($_POST['label'] ?? ''),
            'piece_count'  => (int) ($_POST['piece_count'] ?? 0),
            'base_price'   => (float) ($_POST['base_price'] ?? 0),
            'is_available' => isset($_POST['is_available']) ? 1 : 0,
        ]);

        flash('success', 'Variant updated.');
        redirect(base_url('admin/products/' . $productId . '/edit'));
    }

    public function variantsDestroy(): void
    {
        Auth::requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(base_url('admin/products'));
        }

        $variantId = (int) ($_POST['variant_id'] ?? 0);
        $productId = (int) ($_POST['product_id'] ?? 0);
        $deleted   = ProductVariant::delete($variantId);
        if ($deleted) {
            flash('success', 'Variant deleted.');
        } else {
            flash('error', 'Cannot delete this variant — it has existing order references.');
        }
        redirect(base_url('admin/products/' . $productId . '/edit'));
    }


    public function orders(): void
    {
        Auth::requireRole('admin');
        $filters = [
            'status'    => $_GET['status'] ?? '',
            'date_from' => $_GET['date_from'] ?? '',
            'date_to'   => $_GET['date_to'] ?? '',
        ];
        $orders = Order::getAllWithFilters(array_filter($filters));
        require __DIR__ . '/../views/admin/orders/index.php';
    }

    public function ordersDetail(): void
    {
        Auth::requireRole('admin');
        $id    = (int) ($_GET['id'] ?? 0);
        $order = Order::findDetailById($id);
        if (!$order) {
            flash('error', 'Order not found.');
            redirect(base_url('admin/orders'));
        }
        require __DIR__ . '/../views/admin/orders/detail.php';
    }

    public function ordersUpdateStatus(): void
    {
        Auth::requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(base_url('admin/orders'));
        }
        $id     = (int) ($_POST['order_id'] ?? 0);
        $status = $_POST['status'] ?? '';
        if (Order::advanceStatus($id, $status)) {
            flash('success', 'Order status updated.');
        } else {
            flash('error', 'The selected status is unavailable. Record cash payment before completing pickup.');
        }
        if (($_POST['return_to'] ?? '') === 'dashboard') {
            redirect(base_url('admin'));
        }
        redirect(base_url('admin/orders/detail') . '?id=' . $id);
    }

    public function ordersConfirmPayment(): void
    {
        Auth::requireRole('admin');
        $id = (int) ($_POST['order_id'] ?? 0);
        if (Payment::confirmCashPickup($id, (int) Auth::user()['user_id'])) {
            flash('success', 'Cash payment recorded.');
        } else {
            flash('error', 'Only a ready order with a pending payment can be paid.');
        }
        redirect(base_url('admin/orders/detail') . '?id=' . $id);
    }

    public function cancelOrder(): void
    {
        Auth::requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(base_url('admin/orders'));
        }
        $id     = (int) ($_POST['order_id'] ?? 0);
        $reason = trim($_POST['cancellation_reason'] ?? '');
        $user   = Auth::user();

        $cancelled = Order::cancel($id, (int) $user['user_id'], $reason, ['pending', 'preparing', 'ready']);
        if ($cancelled) {
            flash('success', 'Order cancelled.');
        } else {
            flash('error', 'Could not cancel this order.');
        }
        redirect(base_url('admin/orders'));
    }

    // ── REPORTS ───────────────────────────────────────────────────

    public function reports(): void
    {
        Auth::requireRole('admin');

        $dateFrom = $_GET['date_from'] ?? date('Y-m-d', strtotime('-6 days'));
        $dateTo   = $_GET['date_to']   ?? date('Y-m-d');
        if (!valid_date($dateFrom) || !valid_date($dateTo) || $dateFrom > $dateTo) {
            flash('error', 'Enter a valid report date range.');
            redirect(base_url('admin/reports'));
        }


        $summary         = Order::getSummary($dateFrom, $dateTo);
        $topProducts     = Order::getTopProducts($dateFrom, $dateTo);
        $categoryRevenue = Order::getCategoryRevenue($dateFrom, $dateTo);
        $weeklyTrend     = Order::getWeeklyTrend(7);

        require __DIR__ . '/../views/admin/reports/index.php';
    }
    private function validateForm(string $resource, string $route): void
    {
        $rules = match ($resource) {
            'categories' => [
                'name' => ['Category name', 'text', 100, true],
                'description' => ['Description', 'text', 16000, false],
                'display_order' => ['Display order', 'integer', [0, 2147483647], false],
            ],
            'products' => [
                'name' => ['Product name', 'text', 150, true],
                'description' => ['Description', 'text', 16000, false],
                'category_id' => ['Category', 'integer', [1, 4294967295], true],
            ],
            'variants' => [
                'label' => ['Variant label', 'text', 80, true],
                'piece_count' => ['Pieces', 'integer', [0, 65535], true],
                'base_price' => ['Price', 'money', 0.01, true],
            ],
        };
        $errors = validate_fields($_POST, $rules);
        if ($resource === 'products' && !$errors && !Category::findById((int) $_POST['category_id'])) {
            $errors['category_id'] = 'Select an existing category.';
        }
        if ($errors) {
            $_SESSION['_form_errors'] = $errors;
            flash('error', implode(' ', $errors));
            redirect(base_url($route));
        }
    }
}
