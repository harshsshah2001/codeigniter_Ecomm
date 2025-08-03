<!DOCTYPE html>
<html>
<head>
    <title>All Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<style>
    .container {
  margin-left: 250px; /* match your sidebar width */
}

</style>
<body>
<?php include(APPPATH . 'Views/admin/admin_sidebar.php'); ?>
<div class="container mt-4" style="margin-left: 250px;">
   <h2>Orders List</h2>
<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>Customer Name</th>
            <th>Product Title</th>
            <th>Product Image</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($orders_all_data)): ?>
            <?php foreach ($orders_all_data as $order): ?>
                <tr>
                    <td><?= esc($order['customer_name']) ?></td>
                    <td><?= esc($order['title']) ?></td>
                    <td>
                        <img src="/public/admin/uploads/<?= esc($order['image']) ?>" width="80">
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="3" class="text-center">No orders found.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

</div>

</body>
</html>
