<div class="container py-5">
    <div class="row justify-content-center align-items-center">
        <div class="col-md-6 col-lg-5">
            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <h3 class="fw-bold">Reset Password</h3>
                        <p class="text-muted small">Enter a strong new password to update your account.</p>
                    </div>

                    <?php if (!empty($success)): ?>
                        <div class="alert alert-success text-center py-2"><?= e($success) ?></div>
                    <?php endif; ?>
                    <?php if (!empty($errors['general'])): ?>
                        <div class="alert alert-danger text-center py-2"><?= e($errors['general']) ?></div>
                    <?php endif; ?>

                    <form method="post" novalidate>
                        <input type="hidden" name="csrf_token" value="<?= e($this->auth->csrfToken()) ?>">
                        <input type="hidden" name="token" value="<?= e($token) ?>">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">New Password</label>
                            <input type="password" name="password" class="form-control rounded-3" placeholder="Enter new password" required>
                            <?php if (!empty($errors['password'])): ?><small class="text-danger"><?= e($errors['password']) ?></small><?php endif; ?>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Confirm Password</label>
                            <input type="password" name="confirm_password" class="form-control rounded-3" placeholder="Confirm new password" required>
                            <?php if (!empty($errors['confirm_password'])): ?><small class="text-danger"><?= e($errors['confirm_password']) ?></small><?php endif; ?>
                        </div>
                        <div class="d-grid mt-3">
                            <button class="btn btn-primary rounded-3 py-2 fw-semibold" type="submit">Update Password</button>
                        </div>
                    </form>

                    <p class="text-center mt-4 small">Remembered it? <a href="<?= $this->config['app']['base_url'] ?>/login" class="text-decoration-none fw-semibold">Login</a></p>
                </div>
            </div>
            <p class="text-center text-muted mt-3 small">Password reset link is valid for 60 minutes.</p>
        </div>
    </div>
</div>