
<?php
require_once "db.php";

$stmt = $pdo->query(
    "SELECT * FROM persons ORDER BY last_name"
);

$persons = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Persons Database</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h1>Persons Database</h1>

<a href="add.php" class="button">Add Person</a>

<table>
    <tr>
        <th>ID</th>
        <th>First Name</th>
        <th>Last Name</th>
        <th>Email</th>
        <th>City</th>
    </tr>

    <?php foreach ($persons as $person): ?>
    <tr>
        <td><?= htmlspecialchars($person['id']) ?></td>
        <td><?= htmlspecialchars($person['first_name']) ?></td>
        <td><?= htmlspecialchars($person['last_name']) ?></td>
        <td><?= htmlspecialchars($person['email'] ?? '') ?></td>
        <td><?= htmlspecialchars($person['city'] ?? '') ?></td>
    </tr>
    <?php endforeach; ?>

</table>

</body>
</html>
