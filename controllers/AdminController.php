<?php
/**
 * controllers/AdminController.php
 */

require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/ProductVariant.php';
require_once __DIR__ . '/../models/Flavor.php';
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/PromoCode.php';
require_once __DIR__ . '/../helpers/upload.php';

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
        $today     = date('Y-m-d');
        $summary   = Order::getSummary($today, $today);
        $products  = Product::getAll();
        $activeOrders = Order::getAllWithFilters(['status' => 'pending']);
        $preparingOrders = Order::getAllWithFilters(['status' => 'preparing']);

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
        $allFlavors = Flavor::getAll();
        $productFlavors = Flavor::getByProductId($id);
        $productFlavorIds = array_column($productFlavors, 'flavor_id');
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

    public function productsDestroy(): void
    {
        Auth::requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(base_url('admin/products'));
        }
        $id = (int) ($_POST['product_id'] ?? 0);
        Product::softDelete($id);
        flash('success', 'Product deactivated.');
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
            'max_flavors'  => (int) ($_POST['max_flavors'] ?? 0),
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
            'max_flavors'  => (int) ($_POST['max_flavors'] ?? 0),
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

    // ── FLAVORS ───────────────────────────────────────────────────

    public function flavors(): void
    {
        Auth::requireRole('admin');
        $flavors = Flavor::getAll();
        require __DIR__ . '/../views/admin/flavors/index.php';
    }

    public function flavorsCreate(): void
    {
        Auth::requireRole('admin');
        require __DIR__ . '/../views/admin/flavors/create.php';
    }

    public function flavorsStore(): void
    {
        Auth::requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(base_url('admin/flavors'));
        }
        $this->validateForm('flavors', 'admin/flavors/create');

        Flavor::create([
            'name'             => trim($_POST['name'] ?? ''),
            'is_premium'       => isset($_POST['is_premium']) ? 1 : 0,
            'surcharge_amount' => (float) ($_POST['surcharge_amount'] ?? 0),
            'is_active'        => isset($_POST['is_active']) ? 1 : 0,
        ]);

        flash('success', 'Flavor created.');
        redirect(base_url('admin/flavors'));
    }

    public function flavorsEdit(): void
    {
        Auth::requireRole('admin');
        $id     = (int) ($_GET['id'] ?? 0);
        $flavor = Flavor::findById($id);
        if (!$flavor) {
            flash('error', 'Flavor not found.');
            redirect(base_url('admin/flavors'));
        }
        require __DIR__ . '/../views/admin/flavors/edit.php';
    }

    public function flavorsUpdate(): void
    {
        Auth::requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(base_url('admin/flavors'));
        }
        $this->validateForm('flavors', 'admin/flavors/' . (int) ($_POST['flavor_id'] ?? $_GET['id'] ?? 0) . '/edit');

        $id = (int) ($_POST['flavor_id'] ?? 0);
        Flavor::update($id, [
            'name'             => trim($_POST['name'] ?? ''),
            'is_premium'       => isset($_POST['is_premium']) ? 1 : 0,
            'surcharge_amount' => (float) ($_POST['surcharge_amount'] ?? 0),
            'is_active'        => isset($_POST['is_active']) ? 1 : 0,
        ]);

        flash('success', 'Flavor updated.');
        redirect(base_url('admin/flavors'));
    }

    public function flavorsDestroy(): void
    {
        Auth::requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(base_url('admin/flavors'));
        }
        $id = (int) ($_POST['flavor_id'] ?? 0);
        Flavor::softDelete($id);
        flash('success', 'Flavor deactivated.');
        redirect(base_url('admin/flavors'));
    }

    // ── PRODUCT FLAVORS (assign/unassign) ─────────────────────────

    public function productFlavorsAssign(): void
    {
        Auth::requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(base_url('admin/products'));
        }
        $productId = (int) ($_POST['product_id'] ?? 0);
        $flavorId  = (int) ($_POST['flavor_id'] ?? 0);
        Flavor::assignToProduct($productId, $flavorId);
        flash('success', 'Flavor assigned.');
        redirect(base_url('admin/products/' . $productId . '/edit'));
    }

    public function productFlavorsUnassign(): void
    {
        Auth::requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(base_url('admin/products'));
        }
        $productId = (int) ($_POST['product_id'] ?? 0);
        $flavorId  = (int) ($_POST['flavor_id'] ?? 0);
        Flavor::unassignFromProduct($productId, $flavorId);
        flash('success', 'Flavor unassigned.');
        redirect(base_url('admin/products/' . $productId . '/edit'));
    }

    // ── USERS ─────────────────────────────────────────────────────

    public function users(): void
    {
        Auth::requireRole('admin');
        $users = User::getAll();
        require __DIR__ . '/../views/admin/users/index.php';
    }

    public function updateUserRole(): void
    {
        Auth::requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(base_url('admin/users'));
        }
        $userId = (int) ($_POST['user_id'] ?? 0);
        $role   = $_POST['role'] ?? '';
        if (in_array($role, ['customer', 'staff', 'admin'], true)) {
            User::updateRole($userId, $role);
            flash('success', 'User role updated.');
        }
        redirect(base_url('admin/users'));
    }

    public function toggleUserActive(): void
    {
        Auth::requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(base_url('admin/users'));
        }
        $userId = (int) ($_POST['user_id'] ?? 0);
        User::toggleActive($userId);
        flash('success', 'User status toggled.');
        redirect(base_url('admin/users'));
    }

    // ── PROMOS ────────────────────────────────────────────────────

    public function promos(): void
    {
        Auth::requireRole('admin');
        $promos = PromoCode::getAll();
        require __DIR__ . '/../views/admin/promos/index.php';
    }

    public function promosCreate(): void
    {
        Auth::requireRole('admin');
        require __DIR__ . '/../views/admin/promos/create.php';
    }

    public function promosStore(): void
    {
        Auth::requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(base_url('admin/promos'));
        }
        $this->validateForm('promos', 'admin/promos/create');
        PromoCode::create(['is_active' => isset($_POST['is_active']) ? 1 : 0] + $_POST);
        flash('success', 'Promo code created.');
        redirect(base_url('admin/promos'));
    }

    public function promosEdit(): void
    {
        Auth::requireRole('admin');
        $id    = (int) ($_GET['id'] ?? 0);
        $promo = PromoCode::findById($id);
        if (!$promo) {
            flash('error', 'Promo not found.');
            redirect(base_url('admin/promos'));
        }
        require __DIR__ . '/../views/admin/promos/edit.php';
    }

    public function promosUpdate(): void
    {
        Auth::requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(base_url('admin/promos'));
        }
        $this->validateForm('promos', 'admin/promos/' . (int) ($_POST['promo_code_id'] ?? $_GET['id'] ?? 0) . '/edit');
        $id = (int) ($_POST['promo_code_id'] ?? 0);
        PromoCode::update($id, ['is_active' => isset($_POST['is_active']) ? 1 : 0] + $_POST);
        flash('success', 'Promo updated.');
        redirect(base_url('admin/promos'));
    }

    public function promosDeactivate(): void
    {
        Auth::requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(base_url('admin/promos'));
        }
        $id = (int) ($_POST['promo_code_id'] ?? 0);
        PromoCode::deactivate($id);
        flash('success', 'Promo deactivated.');
        redirect(base_url('admin/promos'));
    }

    // ── ORDERS (admin) ────────────────────────────────────────────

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
        $allowed = ['pending', 'preparing', 'ready', 'completed'];
        if (in_array($status, $allowed, true)) {
            Order::updateStatus($id, $status);
            flash('success', 'Order status updated.');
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

        require_once __DIR__ . '/../models/PromoCode.php';
        require_once __DIR__ . '/../models/Flavor.php';

        $summary         = Order::getSummary($dateFrom, $dateTo);
        $topProducts     = Order::getTopProducts($dateFrom, $dateTo);
        $categoryRevenue = Order::getCategoryRevenue($dateFrom, $dateTo);
        $weeklyTrend     = Order::getWeeklyTrend(7);
        $promoUsage      = PromoCode::getUsageSummary($dateFrom, $dateTo);
        $popularFlavors  = Flavor::getPopularFlavors($dateFrom, $dateTo);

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
            'flavors' => [
                'name' => ['Flavor name', 'text', 80, true],
                'surcharge_amount' => ['Surcharge', 'money', 0, false],
            ],
            'promos' => [
                'code' => ['Promo code', 'text', 50, true],
                'description' => ['Description', 'text', 16000, false],
                'discount_type' => ['Discount type', 'choice', ['flat', 'percentage'], true],
                'discount_value' => ['Discount', 'money', 0.01, true],
                'min_order_amount' => ['Minimum order', 'money', 0, false],
                'max_uses' => ['Maximum uses', 'integer', [1, 4294967295], false],
                'per_user_limit' => ['Per-user limit', 'integer', [1, 4294967295], false],
                'valid_from' => ['Start date', 'date', null, true],
                'valid_until' => ['End date', 'date', null, true],
            ],
            'variants' => [
                'label' => ['Variant label', 'text', 80, true],
                'piece_count' => ['Pieces', 'integer', [0, 65535], true],
                'max_flavors' => ['Maximum flavors', 'integer', [0, 255], true],
                'base_price' => ['Price', 'money', 0.01, true],
            ],
        };
        $errors = validate_fields($_POST, $rules);
        if ($resource === 'variants' && !$errors
            && (int) $_POST['max_flavors'] > (int) $_POST['piece_count']) {
            $errors['max_flavors'] = 'Maximum flavors cannot exceed the number of pieces.';
        }
        if ($resource === 'products' && !$errors && !Category::findById((int) $_POST['category_id'])) {
            $errors['category_id'] = 'Select an existing category.';
        }
        if ($resource === 'promos' && !$errors) {
            if ($_POST['valid_until'] < $_POST['valid_from']) {
                $errors['valid_until'] = 'End date must be on or after the start date.';
            }
            if ($_POST['discount_type'] === 'percentage' && (float) $_POST['discount_value'] > 100) {
                $errors['discount_value'] = 'A percentage discount cannot exceed 100.';
            }
            $existing = PromoCode::findByCode($_POST['code']);
            if ($existing && (int) $existing['promo_code_id'] !== (int) ($_POST['promo_code_id'] ?? 0)) {
                $errors['code'] = 'That promo code is already in use.';
            }
        }
        if ($errors) {
            $_SESSION['_form_errors'] = $errors;
            flash('error', implode(' ', $errors));
            redirect(base_url($route));
        }
    }
}
