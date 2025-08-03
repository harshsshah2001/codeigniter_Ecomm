<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- Include Sidebar inside the body -->
<?php include(APPPATH . 'Views/admin/admin_sidebar.php'); ?>

<!-- Success Message -->
<?php if (session()->has('success')): ?>
    <div class="alert alert-success mt-3 ms-5">
        <?= session()->get('success') ?>
    </div>
<?php endif; ?>

<!-- Main Content -->
<div class="container-fluid mt-4" style="margin-left: 250px; max-width: calc(100% - 250px); overflow-x: auto;">

<h1 class="mb-4 mt-4">Welcome to Admin Dashboard</h1>

    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Customer List</h5>
        </div>
        <div class="card-body table-responsive">
    <table class="table table-bordered table-hover">

                <thead class="table-dark">
                    <tr>
                        <th>Name</th>
                        <th>Gender</th>
                        <th>Age</th>
                        <th>Email</th>
                        <th>Action's</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($customer_datas)) : ?>
                        <?php foreach ($customer_datas as $user): ?>
                            <tr>
                                <td><?= esc($user['name']) ?></td>
                                <td><?= esc($user['gender']) ?></td>
                                <td><?= esc($user['age']) ?></td>
                                <td><?= esc($user['email']) ?></td>
                                <td>
                                    <div class="d-flex">
                                        <a href="/edit?id=<?= esc($user['id']) ?>" class="btn btn-warning btn-sm me-2">Edit</a>
                                        <a href="/delete?id=<?= esc($user['id']) ?>" class="btn btn-danger btn-sm">Delete</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">No customer data found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
