<?php

require 'connect.php';

$sql = "SELECT
            Snacks.SnackID,
            Snacks.SnackName,
            Snacks.Price,
            Categories.CategoryName
        FROM Snacks
        LEFT JOIN Categories
        ON Snacks.CategoryID = Categories.CategoryID";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$snacks = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->prepare($sql);
$stmt->execute();
$snacks = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->prepare($sql);

$stmt->execute();

$snacks = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css">
    <title>Snacks Management</title>
</head>

<body>

<h1>Snacks Management System</h1>

<a href="add.php">Add Snacks</a>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Snack Name</th>
    <th>Price</th>
    <th>Category</th>
    <th>Action</th>
</tr>

<?php foreach ($snacks as $snack): ?>


<tr>
    <td><?= htmlspecialchars($snack['SnackID']) ?></td>
    <td><?= htmlspecialchars($snack['SnackName']) ?></td>
    <td><?= htmlspecialchars($snack['Price']) ?></td>
    <td><?= htmlspecialchars($snack['CategoryName'] ?? 'No Category') ?></td>
    <td>
        <a href="edit.php?id=<?= $snack['SnackID'] ?>">Edit</a>
        <a href="delete.php?id=<?= $snack['SnackID'] ?>">Delete</a>
    </td>
</tr>


<?php endforeach; ?>

</table>

</body>
</html>