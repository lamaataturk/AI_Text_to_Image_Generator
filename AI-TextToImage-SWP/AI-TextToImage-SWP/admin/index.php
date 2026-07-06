<?php include '../includes/header.php'; ?>

<section class="dashboard-page">
    <div class="dashboard-header">
        <div>
            <span class="eyebrow">Admin Dashboard</span>
            <h1>System Monitoring</h1>
            <p>Monitor users, generated images, API usage, and performance status.</p>
        </div>
        <a class="btn btn-secondary" href="<?= url('admin/users.php') ?>">Manage Users</a>
    </div>

    <div class="stats-grid">
        <div class="stat-card"><span>Users</span><strong>128</strong><p>Registered accounts</p></div>
        <div class="stat-card"><span>Images</span><strong>1,284</strong><p>Total generated</p></div>
        <div class="stat-card"><span>API Status</span><strong>Online</strong><p>Mock connection</p></div>
        <div class="stat-card"><span>Uptime</span><strong>99%</strong><p>Testing target</p></div>
    </div>

    <section class="content-card">
        <h2>System Health</h2>
        <div class="health-list">
            <div><span>Frontend load time</span><strong>1.2s</strong></div>
            <div><span>Average generation</span><strong>7.8s</strong></div>
            <div><span>Error rate</span><strong>0.8%</strong></div>
            <div><span>Storage usage</span><strong>64%</strong></div>
        </div>
    </section>
</section>

<?php include '../includes/footer.php'; ?>
