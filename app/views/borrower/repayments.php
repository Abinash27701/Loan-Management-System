<div class="card shadow-sm border-0">
    <div class="card-body">
        <h3 class="card-title">Repayment Schedule</h3>
        <div class="table-responsive mt-3">
            <table class="table table-hover align-middle">
                <thead><tr><th>Loan Status</th><th>Due Date</th><th>Amount</th><th>Paid</th><th>Status</th></tr></thead>
                <tbody>
                    <?php foreach ($payments as $payment): ?>
                        <tr>
                            <td><?= e($payment['application_status']) ?></td>
                            <td><?= humanDate($payment['due_date']) ?></td>
                            <td>₹<?= formatMoney($payment['amount_due']) ?></td>
                            <td>₹<?= formatMoney($payment['amount_paid']) ?></td>
                            <td><?= e($payment['status']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
