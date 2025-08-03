<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Home Page</title>

  <!-- Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background-color: #f5f7fa;
      font-family: 'Segoe UI', sans-serif;
    }

    .slider-wrapper {
      position: relative;
      overflow: hidden;
    }

   .card-slider {
  display: flex;
  gap: 20px;
  overflow-x: auto;
  scroll-behavior: smooth;
  scroll-snap-type: x mandatory;
  padding-bottom: 10px;
  padding-inline: 20px;

  -ms-overflow-style: none;  /* IE and Edge */
  scrollbar-width: none;     /* Firefox */
}
.card-slider::-webkit-scrollbar {
  display: none;             /* Chrome, Safari, Opera */
}
    .card {
      flex: 0 0 auto;
      width: 31%;
      min-width: 31%;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
      transition: transform 0.3s ease-in-out;
      scroll-snap-align: start;
    }

    .card-img-top {
  height: 200px;
  object-fit: cover;
  width: 100%;
  display: block; /* ✅ This removes the line below image */
}


    .card:hover {
      transform: translateY(-4px);
    }

    .scroll-btn {
      position: absolute;
      top: 45%;
      transform: translateY(-50%);
      background-color: #333;
      color: white;
      border: none;
      padding: 10px;
      z-index: 10;
      cursor: pointer;
      border-radius: 50%;
    }

    .scroll-left {
      left: 0;
    }

    .scroll-right {
      right: 0;
    }

    @media (max-width: 768px) {
      .card {
        width: 80%;
        min-width: 80%;
      }

      .scroll-btn {
        display: none;
      }
    }
  </style>
</head>
<body>

<div class="container py-4">

  <!-- Header -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Home Page</h2>
    <div>
      <a href="/cart" class="btn btn-outline-secondary">
        <i class="bi bi-cart"></i> Cart
      </a>
      <?php if (session()->has('customer_id')): ?>
        <a href="/logout" class="btn btn-danger">Logout</a>
      <?php else: ?>
        <a href="/register" class="btn btn-primary me-2">Register</a>
        <a href="/login" class="btn btn-success">Login</a>
      <?php endif; ?>
    </div>
  </div>

  <!-- Welcome Message -->
  <?php if(session()->get('customer_name')): ?>
    <div class="alert alert-success text-center">
      Welcome, <?= esc(session()->get('customer_name')) ?>!
    </div>
    <?php session()->remove('customer_name'); ?>
  <?php endif; ?>

  <!-- Slider -->
  <div class="slider-wrapper">
    <button class="scroll-btn scroll-left" onclick="scrollSlider(-1)">
      <i class="bi bi-arrow-left"></i>
    </button>

    <div class="card-slider" id="cardSlider">
      <?php foreach ($products as $product): ?>
        <div class="card">
          <img src="<?= base_url('public/admin/uploads/' . esc($product['image'])) ?>" class="card-img-top" alt="Product Image">
          <div class="card-body">
            <h5 class="card-title"><?= esc($product['title']) ?></h5>
            <p class="card-text"><?= esc($product['body']) ?></p>
            <a href="/cart?product_id=<?= $product['id'] ?>" class="btn btn-outline-primary w-100">🛒 Add to Cart</a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <button class="scroll-btn scroll-right" onclick="scrollSlider(1)">
      <i class="bi bi-arrow-right"></i>
    </button>
  </div>

</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
  const slider = document.getElementById('cardSlider');

  function scrollSlider(direction) {
    const card = slider.querySelector('.card');
    const cardWidth = card.offsetWidth + 20; // including gap
    slider.scrollBy({
      left: direction * cardWidth,
      behavior: 'smooth'
    });
  }
</script>

</body>
</html>
