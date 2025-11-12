<?php
require_once 'config/database.php';

if (!isset($_GET['id'])) {
  die("Post not found.");
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT posts.*, categories.name AS cat_name 
                       FROM posts 
                       JOIN categories ON posts.category_id = categories.id 
                       WHERE posts.id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) die("Post not found.");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?php echo htmlspecialchars($post['title']); ?> - PHP Blog</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/site.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark mb-4">
  <div class="container">
    <a href="index.php" class="navbar-brand">PHP Blog</a>
  </div>
</nav>

<div class="container">
  <div class="row">
    <div class="col-md-8 mx-auto">
      <div class="card mb-4 shadow-sm">
        <?php if ($post['image']): ?>
          <img src="uploads/<?php echo $post['image']; ?>" class="card-img-top" alt="Post Image">
        <?php endif; ?>
        <div class="card-body">
          <h2><?php echo htmlspecialchars($post['title']); ?></h2>
          <p class="text-muted">Category: <?php echo htmlspecialchars($post['cat_name']); ?></p>
          <p><?php echo nl2br($post['content']); ?></p>
        </div>
      </div>

     
      <div class="card mb-4">
        <div class="card-header bg-dark text-white">Comments</div>
        <div class="card-body">
          <?php
          $stmt = $pdo->prepare("SELECT * FROM comments WHERE post_id = ? AND status='approved' ORDER BY created_at DESC");
          $stmt->execute([$id]);
          $comments = $stmt->fetchAll(PDO::FETCH_ASSOC);

          if ($comments):
            foreach ($comments as $c):
          ?>
              <div class="border-bottom mb-3 pb-2">
                <strong><?php echo htmlspecialchars($c['name']); ?></strong>
                <p class="mb-1"><?php echo htmlspecialchars($c['comment']); ?></p>
                <small class="text-muted"><?php echo $c['created_at']; ?></small>
              </div>
          <?php
            endforeach;
          else:
            echo "<p class='text-muted'>No comments yet.</p>";
          endif;
          ?>
        </div>
      </div>

    
      <div class="card mb-4">
        <div class="card-header bg-dark text-white">Leave a Comment</div>
        <div class="card-body">
          <form action="comment_process.php" method="POST">
            <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
            <div class="mb-3">
              <label class="form-label">Name *</label>
              <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Email *</label>
              <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Comment *</label>
              <textarea name="comment" rows="3" class="form-control" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Submit Comment</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>


<?php if (isset($_GET['msg'])): ?>
  <div class="alert alert-<?php echo $_GET['type']; ?> alert-dismissible fade show" role="alert">
    <?php echo htmlspecialchars($_GET['msg']); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif; ?>
<footer class="bg-dark text-white text-center py-3 mt-5">
  <p class="mb-0">&copy; 2025 PHP Blog</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
