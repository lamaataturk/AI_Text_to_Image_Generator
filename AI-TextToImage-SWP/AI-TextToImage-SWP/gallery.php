<?php include 'includes/header.php'; $images = fakeGeneratedImages(); ?>

<section class="page-hero compact">
    <span class="eyebrow">Gallery</span>
    <h1>Explore generated images</h1>
    <p>A polished gallery page for saved and shared AI images.</p>
</section>

<section class="toolbar">
    <input type="search" id="gallerySearch" placeholder="Search prompts or titles...">
    <select id="styleFilter">
        <option value="all">All styles</option>
        <option value="realistic">Realistic</option>
        <option value="creative">Creative</option>
        <option value="cartoon">Cartoon</option>
        <option value="fantasy">Fantasy</option>
    </select>
</section>

<section class="image-grid" id="galleryGrid">
    <?php foreach ($images as $img): ?>
        <article class="image-card" data-title="<?= strtolower($img['title'] . ' ' . $img['prompt']) ?>" data-style="<?= strtolower($img['style']) ?>">
            <img src="<?= $img['image'] ?>" alt="<?= htmlspecialchars($img['title']) ?>">
            <div class="image-card-body">
                <span><?= htmlspecialchars($img['style']) ?></span>
                <h3><?= htmlspecialchars($img['title']) ?></h3>
                <p><?= htmlspecialchars($img['prompt']) ?></p>
                <div class="button-row">
                    <a class="btn btn-secondary small" href="<?= $img['image'] ?>" target="_blank">View</a>
                    <a class="btn btn-primary small" href="<?= $img['image'] ?>" target="_blank">Download</a>
                </div>
            </div>
        </article>
    <?php endforeach; ?>
</section>

<?php include 'includes/footer.php'; ?>
