<?php
include 'config.php';

$id = $_GET['id'] ?? 0;

$stmt = $conn->prepare("DELETE FROM payments WHERE trx = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

header("Location: index.php");
exit();
?>