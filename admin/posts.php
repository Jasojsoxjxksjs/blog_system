<?php
require_once '../config/database.php';
include 'includes/header.php';
include 'includes/sidebar.php';


$message = '';
$message_type = '';


if (isset($_POST['add_post'])) {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $category_id = $_POST['category_id'];
    $status = $_POST['status'];

   
    $image = '';
    if (!empty($_FILES['image']['name'])) {
        $image = time() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/' . $image);
    }

    if (empty($title) || empty($content)) {
        $message = "Title and Content are required!";
        $message_type = "danger";
    } else {
        $stmt = $pdo->prepare("INSERT INTO posts (title, content, image, category_id, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$title, $content, $image, $category_id, $status]);
        $message = "Post added successfully!";
        $message_type = "success";
    }
}


if (isset($_GET['del_id'])) {
    $del_id = $_GET['del_id'];

   
    $stmt = $pdo->prepare("SELECT image FROM posts WHERE id=?");
    $stmt->execute([$del_id]);
    $img = $stmt->fetchColumn();
    if ($img && file_exists("../uploads/$img")) unlink("../uploads/$img");

  
    $stmt = $pdo->prepare("DELETE FROM posts WHERE id=?");
    $stmt->execute([$del_id]);
    $message = "Post deleted successfully!";
    $message_type = "success";

    echo "<script>window.location.href='posts.php';</script>";
    exit();
}


if (isset($_GET['edit_id'])) {
    $edit_id = $_GET['edit_id'];
    $stmt = $pdo->prepare("SELECT * FROM posts WHERE id=?");
    $stmt->execute([$edit_id]);
    $post = $stmt->fetch(PDO::FETCH_ASSOC);
}


if (isset($_POST['update_post'])) {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $category_id = $_POST['category_id'];
    $status = $_POST['status'];
    $edit_id = $_GET['edit_id'];

    $image = $post['image']; 
    if (!empty($_FILES['image']['name'])) {
        if ($image && file_exists("../uploads/$image")) unlink("../uploads/$image");
        $image = time() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/' . $image);
    }

    if (empty($title) || empty($content)) {
        $message = "Title and Content are required!";
        $message_type = "danger";
    } else {
        $stmt = $pdo->prepare("UPDATE posts SET title=?, content=?, image=?, category_id=?, status=? WHERE id=?");
        $stmt->execute([$title, $content, $image, $category_id, $status, $edit_id]);
        $message = "Post updated successfully!";
        $message_type = "success";
        echo "<script>window.location.href='posts.php';</script>";
        exit();
    }
}
?>


<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
  <div class="py-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
      <h1 class="h2"><i class="bi bi-file-text"></i> Posts Management</h1>
    </div>

    
    <?php if ($message): ?>
      <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
        <?php echo $message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    
    <div class="card mb-4">
      <div class="card-header">
        <h5 class="card-title mb-0">
          <?php echo isset($post) ? 'Edit Post' : 'Add New Post'; ?>
        </h5>
      </div>
      <div class="card-body">
        <form method="POST" enctype="multipart/form-data" class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Title *</label>
            <input type="text" class="form-control" name="title" value="<?php echo isset($post) ? htmlspecialchars($post['title']) : ''; ?>">
          </div>

          <div class="col-md-6">
            <label class="form-label">Category *</label>
            <select name="category_id" class="form-select">
              <option value="">Select Category</option>
              <?php
              $cats = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();
              foreach ($cats as $cat) {
                  $selected = (isset($post) && $post['category_id'] == $cat['id']) ? 'selected' : '';
                  echo "<option value='{$cat['id']}' $selected>{$cat['name']}</option>";
              }
              ?>
            </select>
          </div>

          <div class="col-md-12">
            <label class="form-label">Content *</label>
            <textarea class="form-control" rows="5" name="content"><?php echo isset($post) ? htmlspecialchars($post['content']) : ''; ?></textarea>
          </div>

          <div class="col-md-6">
            <label class="form-label">Upload Image</label>
            <input type="file" class="form-control" name="image">
            <?php if (isset($post['image']) && $post['image']): ?>
              <img src="../uploads/<?php echo $post['image']; ?>" alt="Post Image" width="120" class="mt-2 rounded">
            <?php endif; ?>
          </div>

          <div class="col-md-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
              <option value="draft" <?php if (isset($post) && $post['status'] == 'draft') echo 'selected'; ?>>Draft</option>
              <option value="published" <?php if (isset($post) && $post['status'] == 'published') echo 'selected'; ?>>Published</option>
            </select>
          </div>

          <div class="col-md-3 d-flex align-items-end">
            <?php if (isset($post)): ?>
              <button type="submit" class="btn btn-warning w-100" name="update_post">
                <i class="bi bi-pencil-square"></i> Update
              </button>
            <?php else: ?>
              <button type="submit" class="btn btn-primary w-100" name="add_post">
                <i class="bi bi-plus-circle"></i> Add
              </button>
            <?php endif; ?>
          </div>
        </form>
      </div>
    </div>

   
    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0">All Posts</h5>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-striped table-hover">
            <thead>
              <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Category</th>
                <th>Image</th>
                <th>Status</th>
                <th>Created At</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $stmt = $pdo->query("SELECT posts.*, categories.name AS cat_name FROM posts 
                                   JOIN categories ON posts.category_id = categories.id
                                   ORDER BY posts.created_at DESC");
              $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

              foreach ($posts as $p):
              ?>
                <tr>
                  <td><?php echo $p['id']; ?></td>
                  <td><?php echo htmlspecialchars($p['title']); ?></td>
                  <td><?php echo htmlspecialchars($p['cat_name']); ?></td>
                  <td>
                    <?php if ($p['image']): ?>
                      <img src="../uploads/<?php echo $p['image']; ?>" width="80" class="rounded">
                    <?php else: ?>
                      <span class="text-muted">No image</span>
                    <?php endif; ?>
                  </td>
                  <td><?php echo ucfirst($p['status']); ?></td>
                  <td><?php echo $p['created_at']; ?></td>
                  <td>
                    <a href="posts.php?edit_id=<?php echo $p['id']; ?>" class="btn btn-sm btn-primary">
                      <i class="bi bi-pencil"></i> Edit
                    </a>
                    <a href="posts.php?del_id=<?php echo $p['id']; ?>" class="btn btn-sm btn-danger"
                       onclick="return confirm('Are you sure you want to delete this post?')">
                      <i class="bi bi-trash"></i> Delete
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</main>

<?php include 'includes/footer.php'; ?>
