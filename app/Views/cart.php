<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <h2 class="mb-4">🛒 Your Cart</h2>

    <?php if (!empty($products)): ?>
        <div class="row">
            <?php foreach ($products as $product): ?>
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm h-100">
                        <img src="<?= base_url('public/admin/uploads/' . esc($product['image'])) ?>" class="card-img-top" alt="Product Image" style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="card-title"><?= esc($product['title']) ?></h5>
                            <p class="card-text"><?= esc($product['body']) ?></p>
                            <a href="/pament?product_id=<?= $product['id']  ?>" class="btn btn-primary">Purchase</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-warning text-center">Your cart is empty. Go to <a href="/home">Home</a> to add items.</div>
    <?php endif; ?>
</div>
</body>
</html>
