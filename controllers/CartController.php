<?php
/**
 * controllers/CartController.php
 */

require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/ProductVariant.php';

class CartController
{
    public const MAX_QUANTITY = 20;

    /**
     * GET /cart — View cart contents.
     */
    public function index(): void
    {
        Auth::requireLogin();
        require __DIR__ . '/../views/cart/index.php';
    }

    /**
     * POST /cart/add — Add a product variant to the session cart.
     */
    public function add(): void
    {
        Auth::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(base_url('cart'));
        }
        csrf_verify();

        $variantId = isset($_POST['variant_id']) ? (int) $_POST['variant_id'] : 0;
        $quantity  = isset($_POST['quantity']) ? max(1, (int) $_POST['quantity']) : 1;

        $variant = ProductVariant::findById($variantId);
        if (!$variant || !$variant['is_available']) {
            flash('error', 'Selected variant is not available.');
            redirect(base_url('menu'));
        }

        $product = Product::findById((int) $variant['product_id']);
        if (!$product || !$product['is_available']) {
            flash('error', 'Product is not available.');
            redirect(base_url('menu'));
        }

        $cartKey = 'dbms_variant_' . $variantId;
        $currentQuantity = (int) ($_SESSION['cart'][$cartKey]['quantity'] ?? 0);
        if ($quantity > self::MAX_QUANTITY - $currentQuantity) {
            flash('error', 'You can add up to ' . self::MAX_QUANTITY . ' of each variant.');
            redirect(base_url('cart'));
        }
        $basePrice = (float) $variant['base_price'];
        $lineTotal = $basePrice * $quantity;

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        if (isset($_SESSION['cart'][$cartKey])) {
            // Update existing cart item
            $existing = &$_SESSION['cart'][$cartKey];
            $existing['quantity'] += $quantity;
            $existing['line_total'] = $existing['unit_price'] * $existing['quantity'];
            $existing['image_path'] = $product['image_path'];
        } else {
            $_SESSION['cart'][$cartKey] = [
                'product_id'    => (int) $variant['product_id'],
                'product_name'  => $product['name'],
                'image_path'    => $product['image_path'],
                'variant_id'    => $variantId,
                'variant_label' => $variant['label'],
                'quantity'      => $quantity,
                'unit_price'    => $basePrice,
                'line_total'    => $lineTotal,
            ];
        }

        flash('success', $product['name'] . ' added to cart!');
        redirect(base_url('cart'));
    }

    /**
     * POST /cart/update — Change quantity of a cart item.
     */
    public function update(): void
    {
        Auth::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(base_url('cart'));
        }
        csrf_verify();

        $cartKey  = $_POST['cart_key'] ?? '';
        $quantity = isset($_POST['quantity']) ? (int) $_POST['quantity'] : 0;

        if (isset($_SESSION['cart'][$cartKey])) {
            if ($quantity <= 0) {
                unset($_SESSION['cart'][$cartKey]);
            } else {
                $item = &$_SESSION['cart'][$cartKey];
                if ($quantity > self::MAX_QUANTITY && $quantity >= (int) $item['quantity']) {
                    flash('error', 'You can add up to ' . self::MAX_QUANTITY . ' of each variant.');
                    redirect(base_url('cart'));
                }
                $item['quantity'] = $quantity;
                $item['line_total'] = $item['unit_price'] * $quantity;
            }
        }

        redirect(base_url('cart'));
    }

    /**
     * POST /cart/remove — Remove a cart item entirely.
     */
    public function remove(): void
    {
        Auth::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(base_url('cart'));
        }
        csrf_verify();

        $cartKey = $_POST['cart_key'] ?? '';
        if (isset($_SESSION['cart'][$cartKey])) {
            unset($_SESSION['cart'][$cartKey]);
        }

        redirect(base_url('cart'));
    }

    /**
     * GET /cart/count — AJAX endpoint: returns JSON {"count": N}
     */
    public function count(): void
    {
        Auth::requireLogin();
        $cart  = $_SESSION['cart'] ?? [];
        $count = 0;
        foreach ($cart as $item) {
            $count += (int) $item['quantity'];
        }
        header('Content-Type: application/json');
        echo json_encode(['count' => $count]);
        exit;
    }
}
