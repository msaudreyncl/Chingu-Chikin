<?php
/**
 * views/layouts/footer.php
 *
 * Shared footer included at the bottom of every page.
 */
?>
    </div><!-- /.container (opened in header.php) -->
</main>

<footer class="py-4 mt-5 border-top bg-light">
    <div class="container text-center">
        <p class="mb-1 fw-bold" style="color: var(--cc-red);">🍗 Chingu Chikin</p>
        <p class="text-muted small mb-0">Korean-inspired fried chicken, made with love.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php if (!empty($extraJs)): ?>
    <?php foreach ((array) $extraJs as $js): ?>
        <script src="<?= e(base_url($js)) ?>"></script>
    <?php endforeach; ?>
<?php endif; ?>
</body>
</html>
