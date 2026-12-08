<?php
/**
 * controllers/OrderController.php
 */

require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../models/OrderItem.php';
require_once __DIR__ . '/../models/Payment.php';
require_once __DIR__ . '/../models/PromoCode.php';

class OrderController
{
    // ── Checkout ─────────────────────────────────────────────────

    public function index(): void
    {
        $this->showCheckout();
    }

    public function showCheckout(): void
    {
        Auth::requireLogin();

        $cart = $_SESSION['cart'] ?? [];
        if (empty($cart)) {
            flash('error', 'Your cart is empty.');
            redirect(base_url('cart'));
        }

        $user = Auth::user();
        $formErrors = $_SESSION['_checkout_errors'] ?? [];
        $old = $_SESSION['_checkout_input'] ?? [];
        unset($_SESSION['_checkout_errors'], $_SESSION['_checkout_input']);
        require __DIR__ . '/../views/checkout/index.php';
    }

    public function placeOrder(): void
    {
        Auth::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(base_url('checkout'));
        }
        csrf_verify();

        $cart = $_SESSION['cart'] ?? [];
        if (empty($cart)) {
            flash('error', 'Your cart is empty.');
            redirect(base_url('cart'));
        }

        $user        = Auth::user();
        $pickupType  = $_POST['pickup_type'] ?? 'asap';
        $pickupName  = trim($_POST['pickup_name'] ?? '');
        $pickupContact = trim($_POST['pickup_contact'] ?? '');
        $notes       = trim($_POST['notes'] ?? '');
        $pickupTime  = null;

        $errors = validate_fields($_POST, [
            'pickup_type' => ['Pickup type', 'choice', ['asap', 'scheduled'], true],
            'pickup_name' => ['Pickup name', 'text', 120, true],
            'pickup_contact' => ['Contact number', 'text', 20, true],
            'notes' => ['Order notes', 'text', 16000, false],
        ]);

        if ($pickupType === 'scheduled') {
            $dateStr = trim($_POST['pickup_date'] ?? '');
            $timeStr = trim($_POST['pickup_time'] ?? '');

            if (empty($dateStr) || empty($timeStr)) {
                $errors['pickup_date'] = 'Please select a pickup date and time.';
            } else {
                $pickupDatetime = $dateStr . ' ' . $timeStr . ':00';
                $ts = strtotime($pickupDatetime);

                if (!valid_date($dateStr) || !preg_match('/^\d{2}:\d{2}$/D', $timeStr)
                    || $ts === false || date('Y-m-d H:i:s', $ts) !== $pickupDatetime) {
                    $errors['pickup_time'] = 'Invalid pickup date or time.';
                } else {
                    $today   = date('Y-m-d');
                    $maxDate = date('Y-m-d', strtotime('+3 days'));
                    $pickDate = date('Y-m-d', $ts);
                    $pickHour = (int) date('H', $ts);
                    $pickMin  = (int) date('i', $ts);

                    if ($pickDate < $today || $pickDate > $maxDate) {
                        $errors['pickup_date'] = 'Pickup date must be between today and ' . date('M j', strtotime('+3 days')) . '.';
                    } elseif (!in_array($pickMin, [0, 30], true) || $pickHour < 10 || $pickHour > 20 || ($pickHour === 20 && $pickMin > 30)) {
                        $errors['pickup_time'] = 'Choose a half-hour pickup slot between 10:00 AM and 8:30 PM.';
                    } elseif ($ts < time()) {
                        $errors['pickup_time'] = 'Pickup time cannot be in the past.';
                    } else {
                        $pickupTime = $pickupDatetime;
                    }
                }
            }
        }

        if (!empty($errors)) {
            $_SESSION['_checkout_errors'] = $errors;
            $_SESSION['_checkout_input'] = array_intersect_key($_POST, array_flip([
                'pickup_type', 'pickup_name', 'pickup_contact', 'pickup_date', 'pickup_time', 'notes',
            ]));
            redirect(base_url('checkout'));
        }

        $promo = $_SESSION['promo'] ?? null;

        try {
            $orderId = Order::create([
                'user_id'                => (int) $user['user_id'],
                'pickup_name'            => $pickupName,
                'pickup_contact'         => $pickupContact,
                'pickup_type'            => $pickupType,
                'preferred_pickup_time'  => $pickupTime,
                'notes'                  => $notes ?: null,
            ], $cart, $promo);

            // Clear cart + promo from session
            unset($_SESSION['cart'], $_SESSION['promo']);

            $_SESSION['last_order_id'] = $orderId;
            redirect(base_url('orders/confirmation'));

        } catch (Throwable $e) {
            flash('error', 'There was a problem placing your order. Please try again.');
            redirect(base_url('checkout'));
        }
    }

    public function confirmation(): void
    {
        Auth::requireLogin();

        $orderId = $_SESSION['last_order_id'] ?? null;
        if (!$orderId) {
            redirect(base_url('orders/history'));
        }
        unset($_SESSION['last_order_id']);

        $order = Order::findDetailById((int) $orderId);
        if (!$order) {
            redirect(base_url('orders/history'));
        }

        require __DIR__ . '/../views/orders/confirmation.php';
    }

    // ── Customer order history / detail / track ───────────────────

    public function history(): void
    {
        Auth::requireLogin();
        $user   = Auth::user();
        $orders = Order::findByUserId((int) $user['user_id']);
        require __DIR__ . '/../views/orders/history.php';
    }

    public function detail(): void
    {
        Auth::requireLogin();
        $user    = Auth::user();
        $orderId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

        $order = Order::findDetailById($orderId);
        if (!$order || (int) $order['user_id'] !== (int) $user['user_id']) {
            http_response_code(404);
            require __DIR__ . '/../views/errors/404.php';
            return;
        }

        require __DIR__ . '/../views/orders/detail.php';
    }

    public function track(): void
    {
        $order  = null;
        $searched = false;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $searched = true;
            $ref  = trim($_POST['order_reference'] ?? '');
            $name = trim($_POST['pickup_name'] ?? '');
            if (!empty($ref) && !empty($name)) {
                $order = Order::findByReferenceAndName($ref, $name);
                if ($order) {
                    $order = Order::findDetailById((int) $order['order_id']);
                }
            }
        }
        require __DIR__ . '/../views/orders/track.php';
    }

    // ── Customer cancellation ─────────────────────────────────────

    public function cancelOrder(): void
    {
        Auth::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(base_url('orders/history'));
        }
        csrf_verify();

        $user    = Auth::user();
        $orderId = isset($_POST['order_id']) ? (int) $_POST['order_id'] : 0;
        $reason  = trim($_POST['cancellation_reason'] ?? '');

        if ($reason === '' || mb_strlen($reason) > 16000) {
            flash('error', 'Enter a cancellation reason of up to 16,000 characters.');
            redirect(base_url('orders/detail') . '?id=' . $orderId);
        }

        // Verify ownership
        $order = Order::findById($orderId);
        if (!$order || (int) $order['user_id'] !== (int) $user['user_id']) {
            http_response_code(403);
            flash('error', 'You do not have permission to cancel this order.');
            redirect(base_url('orders/history'));
        }

        $cancelled = Order::cancel($orderId, (int) $user['user_id'], $reason, ['pending']);
        if ($cancelled) {
            flash('success', 'Order cancelled successfully.');
        } else {
            flash('error', 'This order cannot be cancelled (it may already be preparing or completed).');
        }

        redirect(base_url('orders/history'));
    }
}
