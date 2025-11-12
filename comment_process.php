<?php
require_once 'config/database.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $post_id = $_POST['post_id'];
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $comment = trim($_POST['comment']);


    if (!empty($name) && !empty($email) && !empty($comment)) {
        $stmt = $pdo->prepare("INSERT INTO comments (post_id, name, email, comment, status) VALUES (?, ?, ?, ?, 'pending')");
        $stmt->execute([$post_id, $name, $email, $comment]);
        $msg = "تم إرسال تعليقك بنجاح! سيتم مراجعته من قبل الإدارة قبل النشر.";
        $type = "success";
    } else {
        $msg = " من فضلك املأ جميع الحقول قبل الإرسال.";
        $type = "danger";
    }

  
    header("Location: single.php?id=$post_id&msg=" . urlencode($msg) . "&type=" . urlencode($type));
    exit();
} else {
    header("Location: index.php");
    exit();
}
?>
<?php
