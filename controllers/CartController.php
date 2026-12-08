<?php
/**
 * controllers/CartController.php
 */

require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/ProductVariant.php';
require_once __DIR__ . '/../models/Flavor.php';
require_once __DIR__ . '/../models/PromoCode.php';

class CartController
{
    /**
     * GET /cart — View cart contents.
     */
    public function index(): void
    {
        Auth::requireLogin();
        require __DIR__ . '/../views/cart/index.php';
    }

    /**
     * POST /cart/add — Add an item with flavor allocation to the session cart.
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
        $productId = isset($_POST['product_id']) ? (int) $_POST['product_id'] : 0;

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

        $pieceCount  = (int) $variant['piece_count'];
        $maxFlavors  = (int) $variant['max_flavors'];
        $basePrice   = (float) $variant['base_price'];

        // Build flavor allocation
        $flavorsData    = [];
        $itemSurcharge  = 0.0;
        $rawAllocations = $_POST['flavor_allocations'] ?? [];

        if ($maxFlavors > 0 && $pieceCount > 0 && !empty($rawAllocations)) {
            $productFlavors = Flavor::getByProductId((int) $variant['product_id']);
            $flavorMap      = [];
            foreach ($productFlavors as $f) {
                $flavorMap[(int) $f['flavor_id']] = $f;
            }

            $totalPieces      = 0;
            $distinctFlavors  = 0;
            $tempFlavors      = [];

            foreach ($rawAllocations as $flavorId => $pieces) {
                $flavorId = (int) $flavorId;
                $pieces   = (int) $pieces;
                if ($pieces <= 0) {
                    continue;
                }
                if (!isset($flavorMap[$flavorId])) {
                    continue;
                }
                $totalPieces += $pieces;
                $distinctFlavors++;
                $f           = $flavorMap[$flavorId];
                $surcharge   = (float) $f['surcharge_amount'];
                $tempFlavors[] = [
                    'flavor_id'           => $flavorId,
                    'flavor_name'         => $f['name'],
                    'pieces'              => $pieces,
                    'surcharge_per_piece' => $surcharge,
                    'is_premium'          => (bool) $f['is_premium'],
                ];
                $itemSurcharge += $pieces * $surcharge;
            }

            // Backend validation
            if ($totalPieces !== $pieceCount) {
                flash('error', "You must allocate exactly {$pieceCount} pieces across flavors.");
                redirect(base_url('menu/product') . '?id=' . (int) $variant['product_id']);
            }
            if ($distinctFlavors > $maxFlavors) {
                flash('error', "You can select at most {$maxFlavors} distinct flavor(s).");
                redirect(base_url('menu/product') . '?id=' . (int) $variant['product_id']);
            }

            $flavorsData = $tempFlavors;
        }

        // Build cart key (uniquely identifies variant + flavor combination)
        $flavorKey = '';
        if (!empty($flavorsData)) {
            $keyParts = [];
            foreach ($flavorsData as $f) {
                $keyParts[] = $f['flavor_id'] . 'x' . $f['pieces'];
            }
            sort($keyParts);
            $flavorKey = md5(implode('|', $keyParts));
        }
        $cartKey = 'variant_' . $variantId . '_' . $flavorKey;

        $lineTotal = ($basePrice + $itemSurcharge) * $quantity;

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        if (isset($_SESSION['cart'][$cartKey])) {
            // Update existing cart item
            $existing = &$_SESSION['cart'][$cartKey];
            $existing['quantity']     += $quantity;
            $existing['line_total']    = ($existing['unit_price'] + $existing['item_surcharge']) * $existing['quantity'];
        } else {
            $_SESSION['cart'][$cartKey] = [
                'product_id'    => (int) $variant['product_id'],
                'product_name'  => $product['name'],
                'variant_id'    => $variantId,
                'variant_label' => $variant['label'],
                'piece_count'   => $pieceCount,
                'max_flavors'   => $maxFlavors,
                'quantity'      => $quantity,
                'unit_price'    => $basePrice,
                'flavors'       => $flavorsData,
                'item_surcharge'=> $itemSurcharge,
                'line_total'    => $lineTotal,
            ];
        }

        flash('success', e($product['name']) . ' added to cart!');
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
                $item['quantity']   = $quantity;
                $item['line_total'] = ($item['unit_price'] + $item['item_surcharge']) * $quantity;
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
     * POST /cart/apply-promo — Validate and store a promo code in session.
     */
    public function applyPromo(): void
    {
        Auth::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(base_url('cart'));
        }
        csrf_verify();

        $code    = trim($_POST['promo_code'] ?? '');
        $user    = Auth::user();
        $cart    = $_SESSION['cart'] ?? [];

        $subtotal = 0.0;
        foreach ($cart as $item) {
            $subtotal += (float) $item['line_total'];
        }

        if (empty($code)) {
            flash('error', 'Please enter a promo code.');
            redirect(base_url('cart'));
        }

        $promo = PromoCode::findByCode($code);
        if (!$promo) {
            flash('error', 'Promo code not found.');
            redirect(base_url('cart'));
        }

        $result = PromoCode::validateForUser($promo, (int) $user['user_id'], $subtotal);
        if (!$result['valid']) {
            flash('error', $result['error']);
            redirect(base_url('cart'));
        }

        $_SESSION['promo'] = [
            'promo_code_id'  => (int) $promo['promo_code_id'],
            'code'           => $promo['code'],
            'discount_type'  => $promo['discount_type'],
            'discount_value' => (float) $promo['discount_value'],
            'discount_amount'=> (float) $result['discount'],
        ];

        flash('success', 'Promo code applied! You save ' . format_currency((float) $result['discount']) . '.');
        redirect(base_url('cart'));
    }

    /**
     * POST /cart/remove-promo — Remove applied promo from session.
     */
    public function removePromo(): void
    {
        Auth::requireLogin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_verify();
        }
        unset($_SESSION['promo']);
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
