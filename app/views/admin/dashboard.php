<div class="row g-4">
    <div class="col-md-3"><div class="card p-3"><h5>Total Applications</h5><p class="fs-3"><?= e($dashboardData['total_applications'] ?? 0) ?></p></div></div>
    <div class="col-md-3"><div class="card p-3"><h5>Approved Loans</h5><p class="fs-3"><?= e($dashboardData['approved_loans'] ?? 0) ?></p></div></div>
    <div class="col-md-3"><div class="card p-3"><h5>Pending Loans</h5><p class="fs-3"><?= e($dashboardData['pending_loans'] ?? 0) ?></p></div></div>
    <div class="col-md-3"><div class="card p-3"><h5>Overdue Installments</h5><p class="fs-3"><?= e($dashboardData['overdue_installments'] ?? 0) ?></p></div></div>
</div>
<div class="mt-4">
    <h3>Latest audit events</h3>
    <p>Use Reports to track approvals and application changes.</p>
</div>
