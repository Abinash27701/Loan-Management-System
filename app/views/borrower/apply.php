<?php
$productMap = [];
foreach ($loanTypes as $type) {
    $productMap[$type['id']] = $type;
}
$selectedLoanType = intval($_POST['loan_type_id'] ?? ($loanTypes[0]['id'] ?? 0));
$enteredAmount = e($_POST['amount'] ?? '');
$enteredTerm = e($_POST['term_months'] ?? '');
$enteredReason = e($_POST['reason'] ?? '');
?>
<div class="row gy-4">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h3 class="card-title mb-4">New Loan Application</h3>
                <?php if (!empty($errors['general'])): ?><div class="alert alert-danger"><?= e($errors['general']) ?></div><?php endif; ?>
                <?php if (!empty($success)): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
                <form method="post" enctype="multipart/form-data" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= e($this->auth->csrfToken()) ?>">
                    <div class="row gy-3">
                        <div class="col-md-6">
                            <label class="form-label">Loan Product</label>
                            <select id="loanType" name="loan_type_id" class="form-select" required>
                                <?php foreach ($loanTypes as $type): ?>
                                    <option value="<?= e($type['id']) ?>" <?= $selectedLoanType === (int) $type['id'] ? 'selected' : '' ?>><?= e($type['name']) ?> - <?= e($type['interest_rate']) ?>%</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Amount</label>
                            <input id="loanAmount" name="amount" type="number" class="form-control" value="<?= $enteredAmount ?>" required>
                            <div class="form-text text-danger"><?= e($errors['amount'] ?? '') ?></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Term (months)</label>
                            <input id="loanTerm" name="term_months" type="number" class="form-control" value="<?= $enteredTerm ?>" required>
                            <div class="form-text text-danger"><?= e($errors['term_months'] ?? '') ?></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Upload Document</label>
                            <input name="document" type="file" class="form-control" accept="application/pdf,image/*" required>
                            <div class="form-text text-danger"><?= e($errors['document'] ?? '') ?></div>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Loan Purpose</label>
                            <textarea name="reason" class="form-control" rows="4" required><?= $enteredReason ?></textarea>
                            <div class="form-text text-danger"><?= e($errors['reason'] ?? '') ?></div>
                        </div>
                        <div class="col-12">
                            <button class="btn btn-primary">Submit Application</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow-sm border-0 loan-summary">
            <div class="card-body">
                <h5 class="card-title mb-3">EMI Calculator</h5>
                <p class="text-muted">Review the monthly payment, total interest, and total payable amount before you submit.</p>
                <div class="mb-3">
                    <div class="small text-uppercase text-muted">Interest Rate</div>
                    <div class="h4 mb-0" id="interestRateText"></div>
                </div>
                <div class="mb-3">
                    <div class="small text-uppercase text-muted">Monthly EMI</div>
                    <div class="h3 fw-semibold" id="emiAmount">₹0.00</div>
                </div>
                <div class="mb-3">
                    <div class="small text-uppercase text-muted">Total Interest</div>
                    <div class="fw-semibold" id="totalInterest">₹0.00</div>
                </div>
                <div class="mb-3">
                    <div class="small text-uppercase text-muted">Total Payable</div>
                    <div class="fw-semibold" id="totalPayable">₹0.00</div>
                </div>
                <div class="mt-4 p-3 bg-light rounded-3">
                    <div class="small text-uppercase text-muted">Loan product</div>
                    <div id="loanSummaryText">Select loan product and amount to start.</div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    const loanProducts = <?= json_encode($productMap, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
    const loanType = document.getElementById('loanType');
    const loanAmount = document.getElementById('loanAmount');
    const loanTerm = document.getElementById('loanTerm');
    const interestRateText = document.getElementById('interestRateText');
    const emiAmount = document.getElementById('emiAmount');
    const totalInterest = document.getElementById('totalInterest');
    const totalPayable = document.getElementById('totalPayable');
    const loanSummaryText = document.getElementById('loanSummaryText');

    function formatCurrency(value) {
        return '₹' + Number(value).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function computeEmi(principal, annualRate, termMonths) {
        const P = Number(principal);
        const R = Number(annualRate) / 12 / 100;
        const N = Number(termMonths);
        if (!P || !R || !N) {
            return 0;
        }
        return (P * R) / (1 - Math.pow(1 + R, -N));
    }

    function updateEmiCalculator() {
        const selectedId = loanType.value;
        const product = loanProducts[selectedId] || null;
        const principal = Number(loanAmount.value);
        const term = Number(loanTerm.value);
        const rate = product ? Number(product.interest_rate) : 0;

        interestRateText.textContent = product ? rate.toFixed(2) + '%' : '—';
        loanSummaryText.textContent = product ? `${product.name} • ${product.term_months} months` : 'Choose a product to see details.';

        const emi = computeEmi(principal, rate, term);
        if (!emi || !principal || !term) {
            emiAmount.textContent = '₹0.00';
            totalInterest.textContent = '₹0.00';
            totalPayable.textContent = '₹0.00';
            return;
        }

        const totalPay = emi * term;
        const interestCost = totalPay - principal;
        emiAmount.textContent = formatCurrency(emi);
        totalInterest.textContent = formatCurrency(interestCost);
        totalPayable.textContent = formatCurrency(totalPay);
    }

    [loanType, loanAmount, loanTerm].forEach(element => {
        if (element) {
            element.addEventListener('input', updateEmiCalculator);
            element.addEventListener('change', updateEmiCalculator);
        }
    });

    updateEmiCalculator();
</script>
