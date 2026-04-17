<div class="container py-5">
    <div class="row justify-content-center align-items-center">
        <div class="col-md-5 col-lg-4">
            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-body p-4">

                    <!-- Title -->
                    <div class="text-center mb-4">
                        <h3 class="fw-bold">Welcome Back</h3>
                        <p class="text-muted small">Login to your borrower account</p>
                    </div>

                    <!-- Error Message -->
                    <?php if (!empty($errors['general'])): ?>
                        <div class="alert alert-danger text-center py-2">
                            <?= e($errors['general']) ?>
                        </div>
                    <?php endif; ?>

                    <!-- Form -->
                    <form method="post" novalidate>
                        <input type="hidden" name="csrf_token" value="<?= e($this->auth->csrfToken()) ?>">

                        <!-- Email -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email Address</label>
                            <input 
                                type="email" 
                                name="email" 
                                value="<?= e($old['email'] ?? '') ?>" 
                                class="form-control rounded-3" 
                                placeholder="Enter your email"
                                required>
                            <?php if (!empty($errors['email'])): ?>
                                <small class="text-danger"><?= e($errors['email']) ?></small>
                            <?php endif; ?>
                        </div>

                        <!-- Password -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password</label>
                            <input 
                                type="password" 
                                name="password" 
                                class="form-control rounded-3" 
                                placeholder="Enter your password"
                                required>
                            <?php if (!empty($errors['password'])): ?>
                                <small class="text-danger"><?= e($errors['password']) ?></small>
                            <?php endif; ?>
                        </div>

                        <!-- Button -->
                        <div class="d-grid mb-3">
                            <button class="btn btn-primary rounded-3 py-2 fw-semibold" type="submit">
                                Login
                            </button>
                        </div>

                        <!-- Extra Links -->
                        <div class="d-flex justify-content-between small">
                            <a href="<?= $this->config['app']['base_url'] ?>/forgot-password" class="text-decoration-none">Forgot password?</a>
                            <a href="<?= $this->config['app']['base_url'] ?>/register" class="text-decoration-none">
                                Create account
                            </a>
                        </div>

                    </form>
                </div>
            </div>

            <!-- Footer Note -->
            <p class="text-center text-muted mt-3 small">
                Secure borrower portal © <?= date('Y') ?>
            </p>
        </div>
    </div>
</div>