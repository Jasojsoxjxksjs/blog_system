<?php
require_once '../config/database.php';
include 'includes/header.php';
include 'includes/sidebar.php';


$message = '';
$message_type = '';



if (isset($_GET['approve_id'])) {
    $id = $_GET['approve_id'];
    $stmt = $pdo->prepare("UPDATE comments SET status='approved' WHERE id=?");
    $stmt->execute([$id]);
    $message = "Comment approved successfully!";
    $message_type = "success";
}



if (isset($_GET['reject_id'])) {
    $id = $_GET['reject_id'];
    $stmt = $pdo->prepare("UPDATE comments SET status='rejected' WHERE id=?");
    $stmt->execute([$id]);
    $message = "Comment rejected successfully!";
    $message_type = "warning";
}



if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $stmt = $pdo->prepare("DELETE FROM comments WHERE id=?");
    $stmt->execute([$id]);
    $message = "Comment deleted successfully!";
    $message_type = "danger";
}
?>


<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
  <div class="py-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
      <h1 class="h2"><i class="bi bi-chat-dots"></i> Comments Management</h1>
    </div>

 
    <?php if ($message): ?>
      <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
        <?php echo $message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

  
    <div class="card shadow-sm">
      <div class="card-header bg-dark text-white">
        <h5 class="mb-0">All Comments</h5>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
              <tr>
                <th>ID</th>
                <th>Post</th>
                <th>Name</th>
                <th>Email</th>
                <th>Comment</th>
                <th>Status</th>
                <th>Created</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $stmt = $pdo->query("SELECT comments.*, posts.title AS post_title 
                                   FROM comments 
                                   JOIN posts ON comments.post_id = posts.id
                                   ORDER BY comments.created_at DESC");
              $comments = $stmt->fetchAll(PDO::FETCH_ASSOC);

              if ($comments):
                foreach ($comments as $c):
              ?>
                <tr>
                  <td><?php echo $c['id']; ?></td>
                  <td><?php echo htmlspecialchars($c['post_title']); ?></td>
                  <td><?php echo htmlspecialchars($c['name']); ?></td>
                  <td><?php echo htmlspecialchars($c['email']); ?></td>
                  <td><?php echo htmlspecialchars($c['comment']); ?></td>
                  <td>
                    <?php if ($c['status'] == 'pending'): ?>
                      <span class="badge bg-warning text-dark">Pending</span>
                    <?php elseif ($c['status'] == 'approved'): ?>
                      <span class="badge bg-success">Approved</span>
                    <?php else: ?>
                      <span class="badge bg-danger">Rejected</span>
                    <?php endif; ?>
                  </td>
                  <td><?php echo $c['created_at']; ?></td>
                  <td>
                    <?php if ($c['status'] == 'pending'): ?>
                      <a href="?approve_id=<?php echo $c['id']; ?>" class="btn btn-sm btn-success">
                        <i class="bi bi-check-circle"></i>
                      </a>
                      <a href="?reject_id=<?php echo $c['id']; ?>" class="btn btn-sm btn-warning">
                        <i class="bi bi-x-circle"></i>
                      </a>
                    <?php endif; ?>
                    <a href="?delete_id=<?php echo $c['id']; ?>" class="btn btn-sm btn-danger"
                       onclick="return confirm('Are you sure you want to delete this comment?')">
                      <i class="bi bi-trash"></i>
                    </a>
                  </td>
                </tr>
              <?php
                endforeach;
              else:
                echo "<tr><td colspan='8' class='text-center text-muted'>No comments yet.</td></tr>";
              endif;
              ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</main>

<?php include 'includes/footer.php'; ?>
