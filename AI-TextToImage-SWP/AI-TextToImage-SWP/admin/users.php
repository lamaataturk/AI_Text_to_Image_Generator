<?php include '../includes/header.php'; ?>

<section class="dashboard-page">
    <div class="dashboard-header">
        <div>
            <span class="eyebrow">Admin</span>
            <h1>User Management</h1>
            <p>Frontend table for viewing registered users and account status.</p>
        </div>
    </div>

    <section class="content-card">
        <div class="table-wrap">
            <table>
                <thead><tr><th>Name</th><th>Email</th><th>Plan</th><th>Status</th><th>Images</th></tr></thead>
                <tbody>
                    <tr><td>Reem Ahmed</td><td>reem@example.com</td><td>Creator</td><td><span class="status success">Active</span></td><td>42</td></tr>
                    <tr><td>Lama Hassan</td><td>lama@example.com</td><td>Starter</td><td><span class="status success">Active</span></td><td>16</td></tr>
                    <tr><td>Omar Akram</td><td>omar@example.com</td><td>Team</td><td><span class="status pending">Review</span></td><td>73</td></tr>
                </tbody>
            </table>
        </div>
    </section>
</section>

<?php include '../includes/footer.php'; ?>
