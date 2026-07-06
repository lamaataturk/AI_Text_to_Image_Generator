<?php
include 'includes/header.php';

$prompt = $_POST['prompt'] ?? '';
$style = $_POST['style'] ?? 'Realistic';
$ratio = $_POST['ratio'] ?? '1:1';
$quality = $_POST['quality'] ?? 'High';
$hasResult = trim($prompt) !== '';
$resultImage = "https://images.unsplash.com/photo-1518709268805-4e9042af2176?auto=format&fit=crop&w=1000&q=80";
?>

<section class="page-hero compact">
    <span class="eyebrow">Generate</span>
    <h1>Create your AI image</h1>
    <p>Enter your prompt, choose style options, and preview the generated result.</p>
</section>

<section class="generator-layout">
    <aside class="panel">
        <h2>Prompt Settings</h2>
        <form action="<?= url('generate.php') ?>" method="POST" class="generator-form">
            <label>Text Prompt</label>
            <textarea name="prompt" required placeholder="Example: a luxury perfume bottle floating in space"><?= htmlspecialchars($prompt) ?></textarea>

            <label>Style</label>
            <select name="style">
                <?php foreach (["Realistic", "Cartoon", "Creative", "Fantasy", "3D Render", "Anime", "Minimal"] as $option): ?>
                    <option <?= $style === $option ? 'selected' : '' ?>><?= $option ?></option>
                <?php endforeach; ?>
            </select>

            <label>Aspect Ratio</label>
            <select name="ratio">
                <?php foreach (["1:1", "16:9", "9:16", "4:3"] as $option): ?>
                    <option <?= $ratio === $option ? 'selected' : '' ?>><?= $option ?></option>
                <?php endforeach; ?>
            </select>

            <label>Quality</label>
            <select name="quality">
                <?php foreach (["Standard", "High", "Ultra"] as $option): ?>
                    <option <?= $quality === $option ? 'selected' : '' ?>><?= $option ?></option>
                <?php endforeach; ?>
            </select>

            <button class="btn btn-primary full" type="submit">Generate Now</button>
            <p class="form-note">This frontend uses a mock preview image. Connect your backend API later without changing the UI.</p>
        </form>
    </aside>

    <section class="result-panel">
        <?php if ($hasResult): ?>
            <div class="result-top">
                <div>
                    <span class="eyebrow">Generated Preview</span>
                    <h2><?= htmlspecialchars($style) ?> Result</h2>
                </div>
                <span class="status success">Completed</span>
            </div>

            <img class="result-image" src="<?= $resultImage ?>" alt="Generated image result">

            <div class="result-details">
                <div>
                    <strong>Prompt</strong>
                    <p><?= htmlspecialchars($prompt) ?></p>
                </div>
                <div>
                    <strong>Style</strong>
                    <p><?= htmlspecialchars($style) ?></p>
                </div>
                <div>
                    <strong>Ratio</strong>
                    <p><?= htmlspecialchars($ratio) ?></p>
                </div>
                <div>
                    <strong>Quality</strong>
                    <p><?= htmlspecialchars($quality) ?></p>
                </div>
            </div>

            <div class="button-row">
                <a href="<?= $resultImage ?>" class="btn btn-primary" target="_blank">Download</a>
                <a href="<?= url('gallery.php') ?>" class="btn btn-secondary">View Gallery</a>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">🎨</div>
                <h2>Your generated image will appear here</h2>
                <p>Write a detailed prompt on the left and click generate.</p>
            </div>
        <?php endif; ?>
    </section>
</section>

<?php include 'includes/footer.php'; ?>
