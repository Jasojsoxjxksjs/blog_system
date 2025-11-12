<?php
require_once 'config/database.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>PHP Blog</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/site.css">
</head>
<body class="bg-light">


<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="index.php"><i class="bi bi-journal-text"></i> PHP Blog</a>
  </div>
</nav>

<div class="container">
  <div class="row">
    
    <div class="col-md-8">
      <h3 class="mb-3">Latest Posts</h3>
      <?php
      $stmt = $pdo->query("SELECT posts.*, categories.name AS cat_name FROM posts 
                           JOIN categories ON posts.category_id = categories.id 
                           WHERE posts.status='published' 
                           ORDER BY posts.created_at DESC");
      $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

      foreach ($posts as $p):
      ?>
      <div class="card mb-4 shadow-sm">
        <?php if ($p['image']): ?>
          <img src="uploads/<?php echo $p['image']; ?>" class="card-img-top" alt="Post Image">
        <?php endif; ?>
        <div class="card-body">
          <h5 class="card-title"><?php echo htmlspecialchars($p['title']); ?></h5>
          <p class="text-muted mb-1">Category: <?php echo htmlspecialchars($p['cat_name']); ?></p>
          <p class="card-text"><?php echo substr(strip_tags($p['content']), 0, 120) . '...'; ?></p>
          <a href="single.php?id=<?php echo $p['id']; ?>" class="btn btn-dark btn-sm">Read More</a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    
    <div class="col-md-4">
      <div class="card mb-4">
        <div class="card-header bg-dark text-white">Categories</div>
        <div class="list-group list-group-flush">
          <?php
          $cats = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();
          foreach ($cats as $cat):
          ?>
          <a href="#" class="list-group-item"><?php echo htmlspecialchars($cat['name']); ?></a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<footer class="bg-dark text-white text-center py-3 mt-5">
  <p class="mb-0">&copy; 2025 PHP Blog</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
