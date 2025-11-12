<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - PHP Blog</title>


  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
 
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
  <!-- Admin: include site-wide overrides. Adjust path relative to admin/ -->
  <link rel="stylesheet" href="../assets/css/site.css">
</head>
<body class="bg-light">
 
  <nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
      <a class="navbar-brand" href="index.php">
        <i class="bi bi-speedometer2"></i> Admin Dashboard
      </a>
      <div class="d-flex align-items-center text-white">
        <span class="me-3"><i class="bi bi-person-circle"></i> Admin User</span>
        <a href="../auth/logout.php" class="btn btn-outline-light btn-sm">
          <i class="bi bi-box-arrow-right"></i> Logout
        </a>
      </div>
    </div>
  </nav>

  
  <div class="container-fluid">
    <div class="row">

