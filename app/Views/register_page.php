<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Register</title>

  <!-- Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

  <style>
    body {
      background-color: #f3f4f6;
      font-family: 'Segoe UI', sans-serif;
    }

    .register-wrapper {
      max-width: 500px;
      margin: 70px auto;
      padding: 40px;
      background-color: #fff;
      border-radius: 10px;
      box-shadow: 0 4px 30px rgba(0, 0, 0, 0.05);
    }

    .register-wrapper h2 {
      font-weight: bold;
      margin-bottom: 25px;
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

  <div class="register-wrapper">
    <h2>Registration Form</h2>

    <form action="/register" method="post" enctype="multipart/form-data">
      <div class="mb-3">
        <input type="text" name="name" class="form-control" placeholder="Name" required>
      </div>

      <div class="mb-3">
        <input type="number" name="age" class="form-control" placeholder="Age" required>
      </div>

      <div class="mb-3">
        <select name="gender" class="form-select" required>
          <option value="" disabled selected>Select gender</option>
          <option value="male">Male</option>
          <option value="female">Female</option>
          <option value="other">Other</option>
        </select>
      </div>

      <div class="mb-3">
        <input type="email" name="email" class="form-control" placeholder="Email" required>
      </div>

      <div class="mb-3">
        <input type="password" name="password" class="form-control" placeholder="Password" required>
      </div>

      <div class="mb-3">
        <input type="file" name="image" class="form-control" required>
      </div>

      <div class="d-grid">
        <button type="submit" class="btn btn-dark">Register</button>
      </div>
    </form>

    <div class="bottom-link">
      Already have an account? <a href="/login">Login here</a>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
