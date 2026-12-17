<?php
/**
 * controllers/StaffController.php
 */

require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../models/Payment.php';

class StaffController
{
    public function index(): void
    {
        $this->queue();
    }

    public function queue(): void
    {
        Auth::requireStaffOrAdmin();

        $allOrders = Order::getTodaysOrders();

        $grouped = ['pending' => [], 'preparing' => [], 'ready' => []];
        foreach ($allOrders as $order) {
            if (isset($grouped[$order['status']])) {
                $grouped[$order['status']][] = $order;
            }
        }

        require __DIR__ . '/../views/staff/queue.php';
    }

    public function updateStatus(): void
    {
        Auth::requireStaffOrAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(base_url('staff'));
        }
        csrf_verify();

        $orderId   = isset($_POST['order_id']) ? (int) $_POST['order_id'] : 0;
        $newStatus = $_POST['status'] ?? '';

        $allowed = ['preparing', 'ready', 'completed'];
        if (!in_array($newStatus, $allowed, true)) {
            flash('error', 'Invalid status.');
            redirect(base_url('staff'));
        }

        $order = Order::findById($orderId);
        if (!$order) {
            flash('error', 'Order not found.');
            redirect(base_url('staff'));
        }

        // Status flow validation
        $flow = [
            'pending'   => 'preparing',
            'preparing' => 'ready',
            'ready'     => 'completed',
        ];
        if (($flow[$order['status']] ?? '') !== $newStatus) {
            flash('error', 'Invalid status transition.');
            redirect(base_url('staff'));
        }

        Order::updateStatus($orderId, $newStatus);
        flash('success', 'Order ' . e($order['order_reference']) . ' marked as ' . $newStatus . '.');
        redirect(base_url('staff'));
    }

    public function confirmPayment(): void
    {
        Auth::requireStaffOrAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(base_url('staff'));
        }
        csrf_verify();

        $orderId = isset($_POST['order_id']) ? (int) $_POST['order_id'] : 0;
        $user    = Auth::user();

        Payment::updateStatus($orderId, 'paid', (int) $user['user_id']);
        flash('success', 'Payment confirmed.');
        redirect(base_url('staff/order-detail') . '?id=' . $orderId);
    }

    public function orderDetail(): void
    {
        Auth::requireStaffOrAdmin();

        $orderId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        $order   = Order::findDetailById($orderId);
        if (!$order) {
            http_response_code(404);
            require __DIR__ . '/../views/errors/404.php';
            return;
        }

        require __DIR__ . '/../views/staff/order_detail.php';
    }

    public function cancelOrder(): void
    {
        Auth::requireStaffOrAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(base_url('staff'));
        }
        csrf_verify();

        $orderId = isset($_POST['order_id']) ? (int) $_POST['order_id'] : 0;
        $reason  = trim($_POST['cancellation_reason'] ?? '');
        $user    = Auth::user();

        if ($reason === '' || mb_strlen($reason) > 16000) {
            flash('error', 'Please provide a cancellation reason.');
            redirect(base_url('staff'));
        }

        $cancelled = Order::cancel($orderId, (int) $user['user_id'], $reason, ['pending', 'preparing']);
        if ($cancelled) {
            flash('success', 'Order cancelled.');
        } else {
            flash('error', 'Could not cancel this order. It may already be ready or completed.');
        }
        redirect(base_url('staff'));
    }
}
