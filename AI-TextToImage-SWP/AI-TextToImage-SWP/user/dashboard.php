<?php include '../includes/header.php'; ?>

<section class="dashboard-page">
    <div class="dashboard-header">
        <div>
            <span class="eyebrow">User Dashboard</span>
            <h1>Welcome, Creator</h1>
            <p>Track your prompt activity, saved images, and generation performance.</p>
        </div>
        <a class="btn btn-primary" href="<?= url('generate.php') ?>">New Generation</a>
    </div>

    <div class="stats-grid">
        <div class="stat-card"><span>Images</span><strong>42</strong><p>Total generated</p></div>
        <div class="stat-card"><span>Downloads</span><strong>18</strong><p>Saved locally</p></div>
        <div class="stat-card"><span>Avg Time</span><strong>7.4s</strong><p>Generation time</p></div>
        <div class="stat-card"><span>Plan</span><strong>Creator</strong><p>Current package</p></div>
    </div>

    <section class="content-card">
        <h2>Recent Activity</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Prompt</th><th>Style</th><th>Status</th><th>Date</th></tr></thead>
                <tbody>
                    <tr><td>Robot painting stars</td><td>Creative</td><td><span class="status success">Done</span></td><td>Today</td></tr>
                    <tr><td>Luxury perfume in space</td><td>Realistic</td><td><span class="status success">Done</span></td><td>Yesterday</td></tr>
                    <tr><td>Fantasy ocean castle</td><td>Fantasy</td><td><span class="status pending">Saved</span></td><td>Apr 20</td></tr>
                </tbody>
            </table>
        </div>
    </section>
</section>

<?php include '../includes/footer.php'; ?>
