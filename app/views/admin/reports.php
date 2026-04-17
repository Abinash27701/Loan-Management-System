<div class="row g-4">
    <div class="col-md-4"><div class="card p-3"><h5>Total Borrowers</h5><p class="fs-3"><?= e($totals['total_users'] ?? 0) ?></p></div></div>
    <div class="col-md-4"><div class="card p-3"><h5>Total Requested</h5><p class="fs-3">₹<?= formatMoney($totals['total_requested'] ?? 0) ?></p></div></div>
    <div class="col-md-4"><div class="card p-3"><h5>Total Approved</h5><p class="fs-3">₹<?= formatMoney($totals['total_approved'] ?? 0) ?></p></div></div>
</div>
<div class="mt-4 card shadow-sm border-0">
    <div class="card-body">
        <h4>Recent Audit Logs</h4>
        <div class="table-responsive">
            <table class="table table-sm">
                <thead><tr><th>When</th><th>User</th><th>Action</th><th>Details</th></tr></thead>
                <tbody>
                    <?php foreach ($logs as $log): ?>
                        <tr>
                            <td><?= humanDate($log['created_at']) ?></td>
                            <td><?= e($log['first_name'] . ' ' . $log['last_name']) ?></td>
                            <td><?= e($log['action']) ?></td>
                            <td><?= e($log['details']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
