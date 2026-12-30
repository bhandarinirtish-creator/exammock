<?php
require 'connect.php';

$id = $_GET['id'] ?? '';

if ($id == '') {
    die("Invalid Snack ID");
}

$sql = "DELETE FROM Snacks WHERE SnackID = :id";

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':id', $id);
$stmt->execute();

header("Location: index.php");
exit();
?>