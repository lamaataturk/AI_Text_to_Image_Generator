<?php include 'includes/header.php'; ?>

<section class="page-hero compact">
    <span class="eyebrow">Pricing</span>
    <h1>Simple subscription plans</h1>
    <p>Frontend pricing page for the business model and future subscription service.</p>
</section>

<section class="pricing-grid">
    <article class="price-card">
        <h2>Starter</h2>
        <p>For students and quick experiments.</p>
        <strong>Free</strong>
        <ul>
            <li>10 mock generations/day</li>
            <li>Standard quality</li>
            <li>Gallery access</li>
        </ul>
        <a class="btn btn-secondary full" href="<?= url('auth/signup.php') ?>">Start Free</a>
    </article>
    <article class="price-card featured">
        <span class="badge">Popular</span>
        <h2>Creator</h2>
        <p>For content creators and marketing teams.</p>
        <strong>199 EGP/mo</strong>
        <ul>
            <li>Unlimited frontend previews</li>
            <li>High quality options</li>
            <li>Prompt history</li>
        </ul>
        <a class="btn btn-primary full" href="<?= url('auth/signup.php') ?>">Choose Creator</a>
    </article>
    <article class="price-card">
        <h2>Team</h2>
        <p>For teams that need shared access.</p>
        <strong>499 EGP/mo</strong>
        <ul>
            <li>Team dashboard</li>
            <li>Admin monitoring</li>
            <li>Priority support</li>
        </ul>
        <a class="btn btn-secondary full" href="<?= url('auth/signup.php') ?>">Contact Sales</a>
    </article>
</section>

<?php include 'includes/footer.php'; ?>
