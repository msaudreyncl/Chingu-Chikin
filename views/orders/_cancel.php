<div class="modal fade" id="<?= e($cancelModalId) ?>" tabindex="-1"
     aria-labelledby="<?= e($cancelModalId) ?>Title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5" id="<?= e($cancelModalId) ?>Title">Cancel order <?= e($order['order_reference']) ?></h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?= e(base_url('orders/cancel-order')) ?>">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <input type="hidden" name="order_id" value="<?= (int) $order['order_id'] ?>">
                    <label class="form-label" for="<?= e($cancelModalId) ?>Reason">Reason for cancellation</label>
                    <textarea id="<?= e($cancelModalId) ?>Reason" name="cancellation_reason"
                              class="form-control" rows="3" required></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="od-btn-ghost od-btn-sm" data-bs-dismiss="modal">Keep order</button>
                    <button type="submit" class="od-btn od-btn-sm">Cancel order</button>
                </div>
            </form>
        </div>
    </div>
</div>
