<?php
require 'connect.php';

$id = $_GET['id'] ?? '';

if ($id == '') {
    die("Invalid Snack ID");
}

$sql = "SELECT * FROM Snacks WHERE SnackID = :id";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':id', $id);
$stmt->execute();

$snack = $stmt->fetch();

if (!$snack) {
    die("Snack not found");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];

    $sql = "UPDATE Snacks
            SET SnackName = :name, Price = :price
            WHERE SnackID = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':name', $name);
    $stmt->bindValue(':price', $price);
    $stmt->bindValue(':id', $id);
    $stmt->execute();

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Snack</title>
</head>
<body>

<h1>Edit Snack</h1>

<form method="POST">

    <label>Snack Name:</label>
    <input type="text" name="name"
           value="<?= htmlspecialchars($snack['SnackName']) ?>"
           required>

    <br><br>

    <label>Price:</label>
    <input type="number" name="price" step="0.01"
           value="<?= htmlspecialchars($snack['Price']) ?>"
           required>

    <br><br>

    <button type="submit">Update Snack</button>

</form>

<br>
<a href="index.php">Back</a>

</body>
</html>