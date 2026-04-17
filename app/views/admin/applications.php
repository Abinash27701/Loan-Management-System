<div class="card shadow-sm border-0">
    <div class="card-body">
        <h3 class="card-title">Loan Applications</h3>
        <div class="table-responsive mt-3">
            <table class="table table-hover align-middle">
                <thead><tr><th>Applicant</th><th>Loan Type</th><th>Amount</th><th>Status</th><th>Applied</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($applications as $app): ?>
                        <tr>
                            <td><?= e($app['first_name'] . ' ' . $app['last_name']) ?></td>
                            <td><?= e($app['loan_type']) ?></td>
                            <td><?= formatMoney($app['amount']) ?></td>
                            <td><?= e($app['status']) ?></td>
                            <td><?= humanDate($app['applied_at']) ?></td>
                            <td>
                                <form method="post" class="d-inline">
                                    <input type="hidden" name="csrf_token" value="<?= e($this->auth->csrfToken()) ?>">
                                    <input type="hidden" name="application_id" value="<?= e($app['id']) ?>">
                                    <button type="submit" name="status" value="approved" class="btn btn-sm btn-success" <?= $app['status'] !== 'pending' ? 'disabled' : '' ?>>Approve</button>
                                </form>
                                <form method="post" class="d-inline">
                                    <input type="hidden" name="csrf_token" value="<?= e($this->auth->csrfToken()) ?>">
                                    <input type="hidden" name="application_id" value="<?= e($app['id']) ?>">
                                    <button type="submit" name="status" value="rejected" class="btn btn-sm btn-danger" <?= $app['status'] !== 'pending' ? 'disabled' : '' ?>>Reject</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
