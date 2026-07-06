<?php include '../includes/header.php'; $images = fakeGeneratedImages(); ?>

<section class="page-hero compact">
    <span class="eyebrow">History</span>
    <h1>Your generation history</h1>
    <p>All previous prompts and generated images in one place.</p>
</section>

<section class="image-grid">
    <?php foreach ($images as $img): ?>
        <article class="image-card">
            <img src="<?= $img['image'] ?>" alt="<?= htmlspecialchars($img['title']) ?>">
            <div class="image-card-body">
                <span><?= htmlspecialchars($img['style']) ?></span>
                <h3><?= htmlspecialchars($img['title']) ?></h3>
                <p><?= htmlspecialchars($img['prompt']) ?></p>
            </div>
        </article>
    <?php endforeach; ?>
</section>

<?php include '../includes/footer.php'; ?>
