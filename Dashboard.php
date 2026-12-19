<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Login | Karibu Shule</title>
  <meta name="robots" content="noindex">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/style1.css">
</head>
<body class="d-flex align-items-center justify-content-center" style="background: var(--brand-soft);">

  <main class="w-100 p-3" style="max-width: 380px;">
    <div class="card border-0 shadow-sm p-4" style="border-radius: var(--radius);">
      <div class="text-center mb-4">
        <span class="brand-mark mx-auto mb-2" aria-hidden="true">KS</span>
        <h1 class="h4 mb-0">Admin login</h1>
      </div>
      <!-- TODO: login is not implemented yet; this form only posts back to this page -->
      <form method="post">
        <div class="mb-3">
          <label for="username" class="form-label">Username</label>
          <input type="text" class="form-control" id="username" name="username" autocomplete="username" required>
        </div>
        <div class="mb-4">
          <label for="password" class="form-label">Password</label>
          <input type="password" class="form-control" id="password" name="password" autocomplete="current-password" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Sign in</button>
      </form>
    </div>
    <p class="text-center mt-3 small"><a href="index.html">&larr; Back to website</a></p>
  </main>

</body>
</html>
