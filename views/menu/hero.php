<section class="hero" aria-labelledby="hero-heading">
    <div class="hero-copy">
        <h1 id="hero-heading">Korean Fried Chicken,<strong>Better with Chingu!</strong></h1>
        <p>Crispy, flavorful Korean fried chicken made to share.</p>
    </div>
    <?php if (is_file($imageDir . 'hero-chicken.png')): ?>
        <img class="hero-chicken" src="<?= e($asset('images/hero-chicken.png')) ?>" alt="Korean fried chicken in a takeaway box" fetchpriority="high">
    <?php endif; ?>
</section>