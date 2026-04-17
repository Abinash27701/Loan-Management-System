<div class="container py-5">
    <div class="row justify-content-center align-items-center">
        <div class="col-md-6 col-lg-4">

            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-body p-4 p-md-5">

                    <!-- Header -->
                    <div class="text-center mb-4">
                        <h3 class="fw-bold">Forgot Password?</h3>
                        <p class="text-muted small">
                            Enter your email and we’ll send you a reset link
                        </p>
                    </div>

                    <!-- Success / Error Message -->
                    <?php if (!empty($success)): ?>
                        <div class="alert alert-success text-center py-2">
                            <?= e($success) ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($resetLink)): ?>
                        <div class="alert alert-info text-center py-2">
                            <a href="<?= e($resetLink) ?>" class="text-decoration-none fw-semibold">Click here to reset your password</a>
                        </div>
                    <?php endif; ?>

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
                                placeholder="Enter your registered email"
                                required>
                            
                            <?php if (!empty($errors['email'])): ?>
                                <small class="text-danger">
                                    <?= e($errors['email']) ?>
                                </small>
                            <?php endif; ?>
                        </div>

                        <!-- Submit -->
                        <div class="d-grid mt-3">
                            <button class="btn btn-primary rounded-3 py-2 fw-semibold" type="submit">
                                Send Reset Link
                            </button>
                        </div>

                    </form>

                    <!-- Back to Login -->
                    <p class="text-center mt-4 small">
                        Remember your password? 
                        <a href="<?= $this->config['app']['base_url'] ?>/login" class="text-decoration-none fw-semibold">
                            Back to Login
                        </a>
                    </p>

                </div>
            </div>

            <!-- Footer -->
            <p class="text-center text-muted mt-3 small">
                Secure account recovery
            </p>

        </div>
    </div>
</div>