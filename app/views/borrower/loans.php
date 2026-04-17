<div class="card shadow-sm border-0">
    <div class="card-body">
        <h3 class="card-title">My Loan Applications</h3>
        <div class="table-responsive mt-3">
            <table class="table table-hover align-middle">
                <thead><tr><th>Loan Type</th><th>Amount</th><th>Term</th><th>Status</th><th>Applied</th></tr></thead>
                <tbody>
                    <?php foreach ($loans as $loan): ?>
                        <tr>
                            <td><?= e($loan['loan_type']) ?></td>
                            <td>₹<?= formatMoney($loan['amount']) ?></td>
                            <td><?= e($loan['term_months']) ?>m</td>
                            <td><?= e($loan['status']) ?></td>
                            <td><?= humanDate($loan['applied_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
