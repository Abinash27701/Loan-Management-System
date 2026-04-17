<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= e($this->config['app']['name'] ?? 'Loan Management System') ?></title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= e($this->config['app']['base_url']) ?>/assets/css/style.css" />
</head>

<body class="bg-light">

<?php
    $base = $this->config['app']['base_url'];
    $user = $this->auth->user();
    $isAuth = $this->auth->isAuthenticated();
    $isAdmin = $isAuth && $user['role_name'] === 'admin';
?>

<!-- 🔷 NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="<?= $base ?>/dashboard">LMS</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto align-items-lg-center">

                <?php if ($isAuth): ?>

                    <!-- Mobile Menu -->
                    <li class="nav-item d-md-none">
                        <a class="nav-link" href="<?= $base ?>/dashboard">Dashboard</a>
                    </li>

                    <?php if ($isAdmin): ?>
                        <li class="nav-item d-md-none"><a class="nav-link" href="<?= $base ?>/admin/users">Users</a></li>
                        <li class="nav-item d-md-none"><a class="nav-link" href="<?= $base ?>/admin/loan-types">Loan Types</a></li>
                        <li class="nav-item d-md-none"><a class="nav-link" href="<?= $base ?>/admin/applications">Applications</a></li>
                        <li class="nav-item d-md-none"><a class="nav-link" href="<?= $base ?>/admin/reports">Reports</a></li>
                    <?php else: ?>
                        <li class="nav-item d-md-none"><a class="nav-link" href="<?= $base ?>/borrower/apply">Apply</a></li>
                        <li class="nav-item d-md-none"><a class="nav-link" href="<?= $base ?>/borrower/loans">My Loans</a></li>
                        <li class="nav-item d-md-none"><a class="nav-link" href="<?= $base ?>/borrower/repayments">Repayments</a></li>
                    <?php endif; ?>

                    <!-- User Info -->
                    <li class="nav-item ms-lg-3">
                        <span class="navbar-text text-white small">
                            <?= e($user['first_name']) ?>
                        </span>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-warning fw-semibold" href="<?= $base ?>/logout">Logout</a>
                    </li>

                <?php else: ?>

                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base ?>/login">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base ?>/register">Register</a>
                    </li>

                <?php endif; ?>

            </ul>
        </div>
    </div>
</nav>

<!-- 🔷 MAIN LAYOUT -->
<div class="container-fluid">
    <div class="row">

        <?php if ($isAuth): ?>

        <!-- 🔹 SIDEBAR -->
        <aside class="col-md-3 col-lg-2 d-none d-md-block bg-white border-end min-vh-100">
            <div class="p-3">

                <div class="mb-4 text-center">
                    <span class="badge bg-primary"><?= e(ucfirst($user['role_name'])) ?></span>
                    <h6 class="mt-2 mb-0"><?= e($user['first_name']) ?></h6>
                    <small class="text-muted">Loan Dashboard</small>
                </div>

                <nav class="nav flex-column gap-2">

                    <a href="<?= $base ?>/dashboard" class="btn btn-light text-start">Dashboard</a>

                    <?php if ($isAdmin): ?>
                        <a href="<?= $base ?>/admin/users" class="btn btn-light text-start">Users</a>
                        <a href="<?= $base ?>/admin/loan-types" class="btn btn-light text-start">Loan Products</a>
                        <a href="<?= $base ?>/admin/applications" class="btn btn-light text-start">Applications</a>
                        <a href="<?= $base ?>/admin/reports" class="btn btn-light text-start">Reports</a>
                    <?php else: ?>
                        <a href="<?= $base ?>/borrower/apply" class="btn btn-light text-start">Apply Loan</a>
                        <a href="<?= $base ?>/borrower/loans" class="btn btn-light text-start">My Loans</a>
                        <a href="<?= $base ?>/borrower/repayments" class="btn btn-light text-start">Repayments</a>
                    <?php endif; ?>

                </nav>
            </div>
        </aside>

        <main class="col-md-9 col-lg-10 p-4">

        <?php else: ?>

        <main class="col-12 p-4">

        <?php endif; ?>

        <!-- 🔷 FLASH MESSAGES -->
        <?php if ($msg = flash($this->session, 'success')): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= e($msg) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($msg = flash($this->session, 'error')): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?= e($msg) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>