<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <h3 class="card-title">Loan Types</h3>
        <?php if (!empty($errors['general'])): ?>
            <div class="alert alert-danger"><?= e($errors['general']) ?></div>
        <?php endif; ?>
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr><th>Name</th><th>Rate</th><th>Term</th><th>Penalty</th><th>Status</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($loanTypes as $type): ?>
                        <tr>
                            <td><?= e($type['name']) ?></td>
                            <td><?= e($type['interest_rate']) ?>%</td>
                            <td><?= e($type['term_months']) ?> months</td>
                            <td><?= e($type['penalty_rate']) ?>%</td>
                            <td><?= $type['status'] ? 'Active' : 'Inactive' ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="card shadow-sm border-0">
    <div class="card-body">
        <h4>Create Loan Type</h4>
        <form method="post" novalidate>
            <input type="hidden" name="csrf_token" value="<?= e($this->auth->csrfToken()) ?>" />
            <div class="row gy-3">
                <div class="col-md-6"><label class="form-label">Loan Name</label><input class="form-control" name="name" required><div class="form-text text-danger"><?= e($errors['name'] ?? '') ?></div></div>
                <div class="col-md-6"><label class="form-label">Interest Rate (%)</label><input type="number" step="0.01" class="form-control" name="interest_rate" required><div class="form-text text-danger"><?= e($errors['interest_rate'] ?? '') ?></div></div>
                <div class="col-md-6"><label class="form-label">Term (months)</label><input type="number" class="form-control" name="term_months" required><div class="form-text text-danger"><?= e($errors['term_months'] ?? '') ?></div></div>
                <div class="col-md-6"><label class="form-label">Penalty Rate (%)</label><input type="number" step="0.01" class="form-control" name="penalty_rate" required><div class="form-text text-danger"><?= e($errors['penalty_rate'] ?? '') ?></div></div>
                <div class="col-md-12 form-check mt-2"><input class="form-check-input" type="checkbox" name="status" id="status" checked><label class="form-check-label" for="status">Active</label></div>
                <div class="col-md-12"><button class="btn btn-success">Save Loan Type</button></div>
            </div>
        </form>
    </div>
</div>
