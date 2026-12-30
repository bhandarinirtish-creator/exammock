<?php

require 'connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = $_POST['name'];
    $price = $_POST['price'];

    $sql = "INSERT INTO Snacks (SnackName, Price)
            VALUES (:name, :price)";

    $stmt = $pdo->prepare($sql);

    $stmt->bindValue(':name', $name);
    $stmt->bindValue(':price', $price);

    $stmt->execute();

    header("Location: index.php");
    exit();

}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Snack</title>
</head>

<body>

    <h1>Add New Snack</h1>

    <form method="POST">

        <label>Snack Name:</label>
        <input type="text" name="name" required>

        <br><br>

        <label>Price:</label>
        <input type="number" name="price" step="0.01" required>

        <br><br>

        <button type="submit">Add Snack</button>

    </form>

    <br>

    <a href="index.php">Back</a>

</body>
</html>
