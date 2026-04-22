<?php
session_start();
require_once 'config.php';
include 'header.php';

if ($_SESSION['user_id'] != 2) {
    echo json_encode(['success' => false]);
    exit;
}

$id = (int)$_POST['id'];
$status = $_POST['status'];

$stmt = $pdo->prepare("UPDATE tickets SET status = ?, updated_at = NOW() WHERE id = ?");
$success = $stmt->execute([$status, $id]);

echo json_encode(['success' => $success]);
?>
<?php require_once 'footer.php'; ?>