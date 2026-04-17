<div class="row g-4">
    <div class="col-md-4"><div class="card p-3"><h5>Total Applications</h5><p class="fs-3"><?= e($borrowerData['total_applications'] ?? 0) ?></p></div></div>
    <div class="col-md-4"><div class="card p-3"><h5>Approved Loans</h5><p class="fs-3"><?= e($borrowerData['approved_loans'] ?? 0) ?></p></div></div>
    <div class="col-md-4"><div class="card p-3"><h5>Rejected Loans</h5><p class="fs-3"><?= e($borrowerData['rejected_loans'] ?? 0) ?></p></div></div>
</div>
<div class="mt-4">
    <p>Access the application form, review repayment history, and manage documents from the menu.</p>
</div>
