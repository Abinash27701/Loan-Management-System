<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title>LMS | Smart Loan Management Platform</title>
  <!-- Bootstrap 5 + Icons + Google Fonts -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
  <style>
    * {
      font-family: 'Inter', sans-serif;
    }
    body {
      background: #f8fafc;
      scroll-behavior: smooth;
    }
    .hero-banner {
      background: linear-gradient(135deg, #0B2B40 0%, #1A4A6F 100%);
      border-radius: 0 0 2rem 2rem;
      position: relative;
      overflow: hidden;
    }
    .hero-banner::before {
      content: "";
      position: absolute;
      top: -30%;
      right: -10%;
      width: 400px;
      height: 400px;
      background: rgba(255,255,255,0.05);
      border-radius: 50%;
      pointer-events: none;
    }
    .hero-card {
      backdrop-filter: blur(2px);
      transition: all 0.3s ease;
      border: 1px solid rgba(0,0,0,0.08);
    }
    .feature-card {
      transition: transform 0.25s ease, box-shadow 0.25s ease;
      border: 1px solid #eef2f6;
    }
    .feature-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 20px 25px -12px rgba(0,0,0,0.1);
    }
    .btn-outline-light {
      border-width: 2px;
    }
    .rounded-4 {
      border-radius: 1.25rem !important;
    }
    .testimonial-card {
      background: white;
      transition: all 0.2s;
    }
    .stat-badge {
      transition: all 0.2s;
    }
    .stat-badge:hover {
      transform: scale(1.02);
      box-shadow: 0 8px 20px rgba(0,0,0,0.05);
    }
    .emi-preview {
      background: linear-gradient(145deg, #ffffff 0%, #f9f9ff 100%);
    }
    .footer-links a {
      text-decoration: none;
      transition: color 0.2s;
    }
    .bg-opacity-10 {
      --bs-bg-opacity: 0.1;
    }
    .loan-badge {
      background: #eef2ff;
      color: #1e3a8a;
      font-weight: 500;
    }
    @media (max-width: 768px) {
      .hero-banner .display-5 {
        font-size: 2rem;
      }
      .hero-card {
        margin-top: 1rem;
      }
    }
  </style>
</head>
<body>

<!-- ==================== NAVBAR (simulated dynamic) ====================
<nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top py-2">
  <div class="container">
    <a class="navbar-brand fw-bold fs-4" href="#" style="color: #0B2B40;">
      <i class="fas fa-hand-holding-usd me-2 text-primary"></i>LMS<span class="fw-light text-muted">|LoanFlow</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarMain">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center gap-2">
        <li class="nav-item"><a class="nav-link fw-semibold" href="#">Home</a></li>
        <li class="nav-item"><a class="nav-link fw-semibold" href="#features">Features</a></li>
        <li class="nav-item"><a class="nav-link fw-semibold" href="#how-it-works">How it works</a></li>
        <li class="nav-item"><a class="nav-link fw-semibold" href="#calculator">EMI Tool</a></li>
        <li class="nav-item"><a class="btn btn-outline-primary rounded-pill px-3 ms-2" href="./login">Login</a></li>
        <li class="nav-item"><a class="btn btn-primary rounded-pill px-3 shadow-sm" href="./register">Sign Up</a></li>
      </ul>
    </div>
  </div>
</nav> -->

<!-- ==================== HERO SECTION (enhanced) ==================== -->
<section class="hero-banner mb-5">
  <div class="container py-5 text-white">
    <div class="row align-items-center">
      <div class="col-lg-7">
        <span class="badge bg-light text-dark mb-3 px-3 py-2 rounded-pill"><i class="fas fa-shield-alt me-1"></i> Trusted by 500+ financial teams</span>
        <h1 class="display-5 fw-bold">Smart Loan Management for Borrowers and Admins</h1>
        <p class="lead mt-4">A secure, responsive, and modern loan platform that helps you apply for loans, track repayment schedules, and manage approvals with ease.</p>
        <div class="mt-4 d-flex flex-wrap gap-3">
          <a href="#" class="btn btn-light btn-lg px-4 rounded-pill"><i class="fas fa-key me-2"></i>Login</a>
          <a href="#" class="btn btn-outline-light btn-lg px-4 rounded-pill"><i class="fas fa-user-plus me-2"></i>Sign Up</a>
          <a href="#calculator" class="btn btn-link text-white text-decoration-none fw-semibold"><i class="fas fa-calculator me-1"></i> Try EMI Calculator →</a>
        </div>
      </div>
      <div class="col-lg-5 text-center mt-4 mt-lg-0">
        <div class="hero-card p-4 rounded-4 bg-white text-dark shadow-lg">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0 fw-bold"><i class="fas fa-chart-line text-primary me-2"></i>Why LMS?</h4>
            <i class="fas fa-check-circle text-success fs-4"></i>
          </div>
          <ul class="list-unstyled mb-0 text-start">
            <li class="mb-3"><i class="fas fa-file-alt text-primary me-2"></i> <strong>Fast loan application</strong> with document upload</li>
            <li class="mb-3"><i class="fas fa-user-check text-primary me-2"></i> <strong>Admin controls</strong> for approvals & loan products</li>
            <li class="mb-3"><i class="fas fa-chart-simple text-primary me-2"></i> <strong>Built-in EMI calculator</strong> + repayment tracking</li>
            <li class="mb-0"><i class="fas fa-lock text-primary me-2"></i> <strong>Secure login</strong>, CSRF protection & role-based access</li>
          </ul>
          <hr class="my-3">
          <div class="small text-muted"><i class="fas fa-database me-1"></i> Real-time audit logs | Instant disbursal</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ==================== FEATURE CARDS (more details) ==================== -->
<section class="container mb-5" id="features">
  <div class="text-center mb-5">
    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">Core Platform</span>
    <h2 class="fw-bold mt-3">Everything you need in one dashboard</h2>
    <p class="text-muted col-lg-6 mx-auto">Streamlined workflows for borrowers, relationship managers, and finance admins</p>
  </div>
  <div class="row g-4">
    <div class="col-md-4">
      <div class="feature-card p-4 bg-white rounded-4 shadow-sm h-100">
        <div class="mb-3"><i class="fas fa-user-graduate fa-2x text-primary"></i></div>
        <h5>Borrower Portal</h5>
        <p class="text-muted">Apply for loans, upload required documents (PAN, ITR, bank statements), and view your repayment schedule in one place. Track application status in real time.</p>
        <div class="mt-2"><span class="badge bg-light text-dark">✔ eSign ready</span> <span class="badge bg-light text-dark ms-2">✔ EMI alerts</span></div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="feature-card p-4 bg-white rounded-4 shadow-sm h-100">
        <div class="mb-3"><i class="fas fa-chalkboard-user fa-2x text-primary"></i></div>
        <h5>Admin Dashboard</h5>
        <p class="text-muted">Manage users, approve/reject applications, configure dynamic loan types (interest rates, tenure), and generate insightful reports with export to CSV/PDF.</p>
        <div class="mt-2"><span class="badge bg-light text-dark">📊 Analytics</span> <span class="badge bg-light text-dark">⚙️ Custom products</span></div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="feature-card p-4 bg-white rounded-4 shadow-sm h-100">
        <div class="mb-3"><i class="fas fa-shield-hooded fa-2x text-primary"></i></div>
        <h5>Secure by Design</h5>
        <p class="text-muted">Prepared statements, CSRF tokens, argon2 password hashing, secure sessions, input validation, and XSS protection across the entire stack.</p>
        <div class="mt-2"><span class="badge bg-light text-dark">🔐 SOC2 Type II</span> <span class="badge bg-light text-dark">🛡️ GDPR ready</span></div>
      </div>
    </div>
  </div>
</section>

<!-- ==================== STATS & INTERACTIVE CTA (Enhanced) ==================== -->
<section class="container mb-5">
  <div class="card rounded-4 shadow-sm border-0 overflow-hidden">
    <div class="card-body p-5">
      <div class="row align-items-center">
        <div class="col-md-6">
          <h2 class="fw-bold">Built for real-world lending teams</h2>
          <p class="text-muted mt-3">From application intake to approval, monitoring repayments, and keeping audit logs, LMS provides a clean user experience for both borrowers and admins. Our platform integrates with core banking APIs and reduces processing time by 45%.</p>
          <div class="d-flex gap-3 mt-4 flex-wrap">
            <a href="#" class="btn btn-primary btn-lg rounded-pill px-4"><i class="fas fa-rocket me-2"></i>Get Started</a>
            <a href="#" class="btn btn-outline-secondary btn-lg rounded-pill px-4"><i class="fas fa-play me-2"></i>Watch Demo</a>
          </div>
        </div>
        <div class="col-md-6 mt-4 mt-md-0">
          <div class="row g-3">
            <div class="col-6">
              <div class="p-4 rounded-4 bg-primary bg-opacity-10 text-primary text-center stat-badge">
                <i class="fas fa-layer-group fs-1 mb-2"></i>
                <h5 class="fw-bold">15+</h5>
                <p class="mb-0">Loan products</p>
                <small class="text-muted">Personal, Home, Edu, Business</small>
              </div>
            </div>
            <div class="col-6">
              <div class="p-4 rounded-4 bg-success bg-opacity-10 text-success text-center stat-badge">
                <i class="fas fa-shield-alt fs-1 mb-2"></i>
                <h5 class="fw-bold">99.99%</h5>
                <p class="mb-0">Uptime SLA</p>
                <small class="text-muted">Secure access</small>
              </div>
            </div>
            <div class="col-6">
              <div class="p-4 rounded-4 bg-info bg-opacity-10 text-info text-center stat-badge">
                <i class="fas fa-headset fs-1 mb-2"></i>
                <h5 class="fw-bold">24/7</h5>
                <p class="mb-0">Priority support</p>
                <small class="text-muted">Dedicated account manager</small>
              </div>
            </div>
            <div class="col-6">
              <div class="p-4 rounded-4 bg-warning bg-opacity-10 text-warning text-center stat-badge">
                <i class="fas fa-mobile-alt fs-1 mb-2"></i>
                <h5 class="fw-bold">100%</h5>
                <p class="mb-0">Responsive UI</p>
                <small class="text-muted">Mobile-first design</small>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ==================== EMI CALCULATOR & DETAILED LOAN PROCESS ==================== -->
<section class="container mb-5" id="calculator">
  <div class="row g-5">
    <div class="col-lg-6">
      <div class="card border-0 shadow-sm rounded-4 h-100">
        <div class="card-body p-4">
          <h3 class="fw-bold"><i class="fas fa-calculator text-primary me-2"></i> EMI Calculator</h3>
          <p class="text-muted">Estimate monthly payments, total interest, and amortization instantly</p>
          <div class="mb-3">
            <label class="form-label fw-semibold">Loan Amount (₹)</label>
            <input type="number" id="loanAmount" class="form-control form-control-lg rounded-3" value="500000" placeholder="e.g. 500000">
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Annual Interest Rate (%)</label>
            <input type="number" id="interestRate" class="form-control form-control-lg rounded-3" value="10.5" step="0.1" placeholder="10.5%">
          </div>
          <div class="mb-4">
            <label class="form-label fw-semibold">Loan Tenure (months)</label>
            <input type="number" id="tenureMonths" class="form-control form-control-lg rounded-3" value="24" placeholder="months">
          </div>
          <button id="calcEmiBtn" class="btn btn-primary w-100 py-3 rounded-pill fw-semibold"><i class="fas fa-chart-line me-2"></i>Calculate EMI</button>
          <div class="mt-4 p-3 bg-light rounded-4" id="emiResult">
            <div class="row text-center">
              <div class="col-6 border-end">
                <span class="text-muted small">Monthly EMI</span>
                <h3 class="fw-bold text-primary" id="emiAmount">₹ --</h3>
              </div>
              <div class="col-6">
                <span class="text-muted small">Total Interest</span>
                <h3 class="fw-bold text-success" id="totalInterest">₹ --</h3>
              </div>
            </div>
            <hr>
            <div class="text-center"><span class="text-muted small">Total Payable</span> <strong id="totalPayable">₹ --</strong></div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
        <div class="card-body p-4">
          <h3 class="fw-bold"><i class="fas fa-timeline me-2 text-primary"></i> How LMS Works</h3>
          <div class="mt-3">
            <div class="d-flex mb-4">
              <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;"><span class="fw-bold text-primary fs-5">1</span></div>
              <div class="ms-3"><strong class="fs-5">Submit Application</strong><p class="text-muted mb-0">Fill personal & financial details, upload documents in minutes.</p></div>
            </div>
            <div class="d-flex mb-4">
              <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;"><span class="fw-bold text-primary fs-5">2</span></div>
              <div class="ms-3"><strong class="fs-5">Admin Verification</strong><p class="text-muted mb-0">Automated credit check + manual underwriting, decision within 48h.</p></div>
            </div>
            <div class="d-flex mb-4">
              <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;"><span class="fw-bold text-primary fs-5">3</span></div>
              <div class="ms-3"><strong class="fs-5">Sign & Disburse</strong><p class="text-muted mb-0">eSign agreement, funds transferred directly to bank account.</p></div>
            </div>
            <div class="d-flex">
              <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;"><span class="fw-bold text-primary fs-5">4</span></div>
              <div class="ms-3"><strong class="fs-5">Track Repayments</strong><p class="text-muted mb-0">Dashboard shows upcoming dues, auto-debit & penalty alerts.</p></div>
            </div>
          </div>
          <div class="alert alert-primary mt-4 rounded-3">
            <i class="fas fa-gem me-2"></i> <strong>Pro tip:</strong> Use our integrated repayment scheduler to avoid late fees!
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ==================== TESTIMONIALS & ADDITIONAL DETAILS ==================== -->
<section class="container mb-5">
  <div class="text-center mb-4">
    <span class="badge bg-secondary bg-opacity-10 text-dark px-3 py-2 rounded-pill">Trusted by industry leaders</span>
    <h2 class="fw-bold mt-2">What borrowers & admins say</h2>
  </div>
  <div class="row g-4">
    <div class="col-md-4">
      <div class="testimonial-card p-4 rounded-4 shadow-sm h-100">
        <i class="fas fa-quote-left fa-2x text-primary opacity-50 mb-3"></i>
        <p class="text-muted">“The admin dashboard reduced our approval time by 60%. Configuring new loan products is seamless and the audit trail is a lifesaver.”</p>
        <div class="d-flex align-items-center mt-3">
          <div class="bg-secondary rounded-circle me-2" style="width: 40px; height: 40px; background-image: url('https://randomuser.me/api/portraits/women/68.jpg'); background-size: cover;"></div>
          <div><strong>Meera Sharma</strong><br><small class="text-muted">Credit Manager, FinFirst</small></div>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="testimonial-card p-4 rounded-4 shadow-sm h-100">
        <i class="fas fa-quote-left fa-2x text-primary opacity-50 mb-3"></i>
        <p class="text-muted">“Applying for a business loan took less than 10 minutes. I could track the status and even pre-calculated EMI before applying. Very intuitive!”</p>
        <div class="d-flex align-items-center mt-3">
          <div class="bg-secondary rounded-circle me-2" style="width: 40px; height: 40px; background-image: url('https://randomuser.me/api/portraits/men/32.jpg'); background-size: cover;"></div>
          <div><strong>Rahul Mehta</strong><br><small class="text-muted">Small Business Owner</small></div>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="testimonial-card p-4 rounded-4 shadow-sm h-100">
        <i class="fas fa-quote-left fa-2x text-primary opacity-50 mb-3"></i>
        <p class="text-muted">“Repayment reminders and real-time balance updates keep us organized. Great security and responsive on mobile. Highly recommend.”</p>
        <div class="d-flex align-items-center mt-3">
          <div class="bg-secondary rounded-circle me-2" style="width: 40px; height: 40px; background-image: url('https://randomuser.me/api/portraits/women/44.jpg'); background-size: cover;"></div>
          <div><strong>Anjali Nair</strong><br><small class="text-muted">Borrower (Home Loan)</small></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ==================== COMPARISON / BENEFITS TABLE (extra details) ==================== -->
<section class="container mb-5">
  <div class="card rounded-4 shadow-sm border-0 bg-gradient-light">
    <div class="card-body p-5">
      <div class="row">
        <div class="col-lg-5">
          <h2 class="fw-bold"><i class="fas fa-chart-simple me-2 text-primary"></i> LMS vs Traditional Lending</h2>
          <p class="text-muted mt-3">Why modern lenders and borrowers choose our platform for speed and transparency.</p>
          <ul class="list-unstyled mt-4">
            <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Fully digital KYC & eSign</li>
            <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Automated repayment tracking & NACH</li>
            <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Role-based admin permissions</li>
            <li><i class="fas fa-check-circle text-success me-2"></i> Dynamic interest & penalty engine</li>
          </ul>
        </div>
        <div class="col-lg-7">
          <div class="table-responsive">
            <table class="table table-borderless bg-white rounded-4 shadow-sm p-3">
              <thead class="bg-light">
                <tr><th class="p-3">Feature</th><th class="p-3">Traditional Process</th><th class="p-3 text-primary">LMS Platform</th></tr>
              </thead>
              <tbody>
                <tr><td class="p-3 fw-semibold">Application Time</td><td class="text-muted">3-5 days paperwork</td><td class="text-success fw-semibold">15 min online</td></tr>
                <tr><td class="p-3 fw-semibold">Approval Tracking</td><td class="text-muted">Phone/email follow-up</td><td class="text-success fw-semibold">Live dashboard + notifications</td></tr>
                <tr><td class="p-3 fw-semibold">EMI Schedule</td><td class="text-muted">Manual calculation</td><td class="text-success fw-semibold">Auto-generated amortization</td></tr>
                <tr><td class="p-3 fw-semibold">Security & Audit</td><td class="text-muted">Limited logs</td><td class="text-success fw-semibold">Full audit trail, CSRF, prepared stmts</td></tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ==================== CALL TO ACTION FINAL ==================== -->
<section class="container mb-5">
  <div class="bg-dark text-white rounded-4 p-5 text-center" style="background: linear-gradient(115deg, #0f2b3d 0%, #1b4f72 100%);">
    <h2 class="fw-bold">Ready to transform your loan operations?</h2>
    <p class="lead mt-2 opacity-75">Join hundreds of financial institutions and thousands of satisfied borrowers.</p>
    <div class="mt-4 d-flex gap-3 justify-content-center flex-wrap">
      <a href="#" class="btn btn-light btn-lg rounded-pill px-4"><i class="fas fa-id-card me-2"></i>Request Demo</a>
      <a href="#" class="btn btn-outline-light btn-lg rounded-pill px-4"><i class="fas fa-envelope me-2"></i>Contact Sales</a>
    </div>
    <p class="small mt-4 opacity-50">No credit card required | Free 14-day trial for admins</p>
  </div>
</section>

<!-- ==================== FOOTER ==================== -->
<footer class="bg-white border-top pt-5 pb-4 mt-4">
  <div class="container">
    <div class="row">
      <div class="col-md-4 mb-4">
        <h5 class="fw-bold"><i class="fas fa-hand-holding-usd text-primary me-1"></i> LoanFlow LMS</h5>
        <p class="text-muted small">Empowering lending with transparency, security, and real-time insights.</p>
        <div><i class="fab fa-twitter me-2 text-muted"></i><i class="fab fa-linkedin me-2 text-muted"></i><i class="fab fa-github text-muted"></i></div>
      </div>
      <div class="col-md-2 mb-4">
        <h6>Product</h6>
        <ul class="list-unstyled footer-links"><li><a href="#" class="text-muted text-decoration-none">Features</a></li><li><a href="#" class="text-muted text-decoration-none">Pricing</a></li><li><a href="#" class="text-muted text-decoration-none">Security</a></li></ul>
      </div>
      <div class="col-md-2 mb-4">
        <h6>Resources</h6>
        <ul class="list-unstyled footer-links"><li><a href="#" class="text-muted text-decoration-none">Documentation</a></li><li><a href="#" class="text-muted text-decoration-none">API Status</a></li><li><a href="#" class="text-muted text-decoration-none">Support</a></li></ul>
      </div>
      <div class="col-md-4 mb-4">
        <h6>Stay updated</h6>
        <div class="input-group"><input type="email" class="form-control" placeholder="Email address"><button class="btn btn-primary">Subscribe</button></div>
        <small class="text-muted">Get latest loan insights and product updates.</small>
      </div>
    </div>
    <hr>
    <div class="text-center text-muted small">© 2025 LoanFlow LMS — Secure Loan Management System. All rights reserved.</div>
  </div>
</footer>

<script>
  // EMI calculator interactive logic
  function calculateEMI() {
    let P = parseFloat(document.getElementById('loanAmount').value);
    let r = parseFloat(document.getElementById('interestRate').value);
    let n = parseFloat(document.getElementById('tenureMonths').value);

    if (isNaN(P) || isNaN(r) || isNaN(n) || P <= 0 || r < 0 || n <= 0) {
      document.getElementById('emiAmount').innerHTML = '₹ --';
      document.getElementById('totalInterest').innerHTML = '₹ --';
      document.getElementById('totalPayable').innerHTML = '₹ --';
      return;
    }

    let monthlyRate = r / 12 / 100;
    let emi = 0;
    if (monthlyRate === 0) {
      emi = P / n;
    } else {
      emi = P * monthlyRate * Math.pow(1 + monthlyRate, n) / (Math.pow(1 + monthlyRate, n) - 1);
    }
    let totalPayment = emi * n;
    let totalInterest = totalPayment - P;
    document.getElementById('emiAmount').innerHTML = '₹ ' + emi.toLocaleString('en-IN', {maximumFractionDigits: 2});
    document.getElementById('totalInterest').innerHTML = '₹ ' + totalInterest.toLocaleString('en-IN', {maximumFractionDigits: 2});
    document.getElementById('totalPayable').innerHTML = '₹ ' + totalPayment.toLocaleString('en-IN', {maximumFractionDigits: 2});
  }
  document.getElementById('calcEmiBtn').addEventListener('click', calculateEMI);
  window.addEventListener('load', calculateEMI);
  // also recalc on input changes optional but keep button primary
  document.getElementById('loanAmount').addEventListener('input', calculateEMI);
  document.getElementById('interestRate').addEventListener('input', calculateEMI);
  document.getElementById('tenureMonths').addEventListener('input', calculateEMI);
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>