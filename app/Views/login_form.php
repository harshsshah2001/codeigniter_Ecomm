<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login</title>

  <!-- Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>

  <style>
    body {
      background-color: #f3f4f6;
      font-family: 'Segoe UI', sans-serif;
    }

    .login-wrapper {
      max-width: 450px;
      margin: 70px auto;
      padding: 40px;
      background-color: #fff;
      border-radius: 8px;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
    }

    .login-wrapper h2 {
      font-weight: bold;
      margin-bottom: 30px;
      text-align: center;
    }

    .form-control:focus {
      border-color: #000;
      box-shadow: none;
    }

    .btn-dark {
      background-color: #333;
      border: none;
    }

    .btn-dark:hover {
      background-color: #000;
    }

    .bottom-link {
      text-align: center;
      margin-top: 20px;
    }

    .bottom-link a {
      color: #333;
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <div class="login-wrapper">
    <!-- Success Flash Message -->
    <?php if(session()->getFlashdata('success')): ?>
      <div class="alert alert-success text-center">
        <?= session()->getFlashdata('success') ?>
      </div>
    <?php endif; ?>

    <h2>Login Form</h2>

    <form action="/login" method="post">
      <div class="mb-3">
        <input type="email" name="email" placeholder="Email" class="form-control" required>
      </div>

      <div class="mb-3">
        <input type="password" name="password" placeholder="Password" class="form-control" required>
      </div>

      <div class="form-check mb-3">
        <input type="checkbox" name="remember" class="form-check-input" id="rememberCheck">
        <label class="form-check-label" for="rememberCheck">Remember Me</label>
      </div>

      <div class="d-grid">
        <button type="submit" class="btn btn-dark">Login</button>
      </div>
    </form>

    <div class="bottom-link">
      Don't have an account? <a href="/register">Register here</a>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
