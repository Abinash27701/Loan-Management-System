<div class="container py-5">
    <div class="row justify-content-center align-items-center">
        <div class="col-md-8 col-lg-6">
            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-body p-4 p-md-5">

                    <div class="text-center mb-4">
                        <h3 class="fw-bold">Create Your Account</h3>
                        <p class="text-muted small">Join as a borrower and get started</p>
                    </div>

                    <form method="post" novalidate>
                        <input type="hidden" name="csrf_token" value="<?= e($this->auth->csrfToken()) ?>">

                        <!-- First + Last Name -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">First Name</label>
                                <input 
                                    type="text"
                                    name="first_name"
                                    value="<?= e($old['first_name'] ?? '') ?>"
                                    class="form-control rounded-3 <?= !empty($errors['first_name']) ? 'is-invalid' : '' ?>"
                                    required
                                    pattern="[A-Za-z]{2,}"
                                    title="Minimum 2 letters only">
                                
                                <div class="invalid-feedback">
                                    <?= e($errors['first_name'] ?? 'Enter a valid first name') ?>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Last Name</label>
                                <input 
                                    type="text"
                                    name="last_name"
                                    value="<?= e($old['last_name'] ?? '') ?>"
                                    class="form-control rounded-3 <?= !empty($errors['last_name']) ? 'is-invalid' : '' ?>"
                                    required
                                    pattern="[A-Za-z]{2,}"
                                    title="Minimum 2 letters only">

                                <div class="invalid-feedback">
                                    <?= e($errors['last_name'] ?? 'Enter a valid last name') ?>
                                </div>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email Address</label>
                            <input 
                                type="email"
                                name="email"
                                value="<?= e($old['email'] ?? '') ?>"
                                class="form-control rounded-3 <?= !empty($errors['email']) ? 'is-invalid' : '' ?>"
                                required>

                            <div class="invalid-feedback">
                                <?= e($errors['email'] ?? 'Enter a valid email address') ?>
                            </div>
                        </div>

                        <!-- Phone -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Phone Number</label>
                            <input 
                                type="tel"
                                name="phone"
                                value="<?= e($old['phone'] ?? '') ?>"
                                class="form-control rounded-3 <?= !empty($errors['phone']) ? 'is-invalid' : '' ?>"
                                required
                                pattern="[0-9]{10}"
                                title="Enter 10 digit phone number">

                            <div class="invalid-feedback">
                                <?= e($errors['phone'] ?? 'Enter a valid 10-digit phone number') ?>
                            </div>
                        </div>

                        <!-- Password -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Password</label>
                                <input 
                                    type="password"
                                    name="password"
                                    class="form-control rounded-3 <?= !empty($errors['password']) ? 'is-invalid' : '' ?>"
                                    required
                                    minlength="8"
                                    pattern="(?=.*[A-Za-z])(?=.*\d).{8,}"
                                    title="At least 8 characters with letters and numbers">

                                <div class="invalid-feedback">
                                    <?= e($errors['password'] ?? 'Password must be 8+ chars with letters & numbers') ?>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Confirm Password</label>
                                <input 
                                    type="password"
                                    name="confirm_password"
                                    class="form-control rounded-3 <?= !empty($errors['confirm_password']) ? 'is-invalid' : '' ?>"
                                    required>

                                <div class="invalid-feedback">
                                    <?= e($errors['confirm_password'] ?? 'Passwords must match') ?>
                                </div>
                            </div>
                        </div>

                        <!-- Submit -->
                        <div class="d-grid mt-3">
                            <button class="btn btn-primary rounded-3 py-2 fw-semibold" type="submit">
                                Create Account
                            </button>
                        </div>

                        <!-- Login -->
                        <p class="text-center mt-4 small">
                            Already have an account?
                            <a href="<?= $this->config['app']['base_url'] ?>/login" class="text-decoration-none fw-semibold">
                                Sign in
                            </a>
                        </p>

                    </form>
                </div>
            </div>

            <p class="text-center text-muted mt-3 small">
                Secure registration • <?= date('Y') ?>
            </p>
        </div>
    </div>
</div>