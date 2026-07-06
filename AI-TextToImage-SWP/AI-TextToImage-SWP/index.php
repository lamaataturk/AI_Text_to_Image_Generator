<?php include 'includes/header.php'; ?>

<section class="hero-section">
    <div class="hero-content">
        <span class="eyebrow">AI-powered creative platform</span>
        <h1>Turn words into beautiful images in seconds.</h1>
        <p>
            Promptora AI lets users enter text prompts, choose a visual style, generate images,
            preview results, download artwork, and manage their creative history.
        </p>

        <form class="prompt-box hero-prompt" action="<?= url('generate.php') ?>" method="POST">
            <textarea name="prompt" required placeholder="Describe your image... Example: a futuristic Cairo skyline at sunset"></textarea>
            <div class="prompt-actions">
                <select name="style">
                    <option>Realistic</option>
                    <option>Cartoon</option>
                    <option>Creative</option>
                    <option>Fantasy</option>
                    <option>3D Render</option>
                </select>
                <button type="submit" class="btn btn-primary">Generate Image</button>
            </div>
        </form>

        <div class="hero-stats">
            <div><strong>≤10s</strong><span>Target generation</span></div>
            <div><strong>99%</strong><span>Testing uptime target</span></div>
            <div><strong>100+</strong><span>Concurrent users target</span></div>
        </div>
    </div>

    <div class="hero-art">
        <div class="floating-card card-one">
            <span>Prompt</span>
            <p>“Robot artist painting stars”</p>
        </div>
        <div class="image-stack">
            <img src="https://images.unsplash.com/photo-1518709268805-4e9042af2176?auto=format&fit=crop&w=900&q=80" alt="AI generated example">
            <img src="https://images.unsplash.com/photo-1448375240586-882707db888b?auto=format&fit=crop&w=900&q=80" alt="AI generated example">
        </div>
        <div class="floating-card card-two">
            <span>Status</span>
            <p>Generated successfully ✨</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="section-heading">
        <span class="eyebrow">Core features</span>
        <h2>Everything required for your project scope</h2>
        <p>Clean frontend screens for authentication, prompt generation, gallery, history, download actions, and admin monitoring.</p>
    </div>

    <div class="feature-grid">
        <article class="feature-card">
            <div class="feature-icon">🔐</div>
            <h3>Secure Authentication UI</h3>
            <p>Login and signup pages prepared for backend connection.</p>
        </article>
        <article class="feature-card">
            <div class="feature-icon">🎨</div>
            <h3>Prompt-to-Image Screen</h3>
            <p>Users can enter prompts, choose styles, aspect ratio, and quality.</p>
        </article>
        <article class="feature-card">
            <div class="feature-icon">🖼️</div>
            <h3>Gallery & History</h3>
            <p>Generated images are displayed in a modern responsive grid.</p>
        </article>
        <article class="feature-card">
            <div class="feature-icon">📊</div>
            <h3>Admin Dashboard</h3>
            <p>Usage cards, user table, API status, and performance monitoring UI.</p>
        </article>
    </div>
</section>

<section class="section split-section">
    <div>
        <span class="eyebrow">Workflow</span>
        <h2>Simple user journey</h2>
        <p>Register, write a prompt, select a style, generate an image, download it, and view it later from history.</p>
        <a href="<?= url('generate.php') ?>" class="btn btn-primary">Try Generator</a>
    </div>
    <div class="timeline">
        <div><strong>01</strong><span>Create account</span></div>
        <div><strong>02</strong><span>Enter prompt</span></div>
        <div><strong>03</strong><span>Generate image</span></div>
        <div><strong>04</strong><span>Save or download</span></div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
