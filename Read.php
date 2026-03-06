<?php
require 'db.php';
$stmt = $pdo->query("SELECT * FROM transactions ORDER BY id DESC");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>Transaction List</title>

<style>
body {
    font-family: Arial;
    background:#f4f6f9;
    padding:40px;
}
.container {
    width:800px;
    margin:auto;
}
h2 { text-align:center; }
a { text-decoration:none; font-weight:bold; color:#007bff; }
table {
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
    background:white;
    box-shadow:0 4px 10px rgba(0,0,0,0.05);
}
th {
    background:#007bff;
    color:white;
    padding:10px;
}
td {
    padding:10px;
    text-align:center;
    border-bottom:1px solid #ddd;
}
tr:hover { background:#f1f1f1; }
.delete { color:red; }
</style>

</head>
<body>

<div class="container">
<h2>Transaction List</h2>

<a href="index.php">+ Add New</a>

<table>
<tr>
    <th>ID</th>
    <th>Item</th>
    <th>Price</th>
    <th>Qty</th>
    <th>Total</th>
    <th>Action</th>
</tr>

<?php foreach ($rows as $row): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['item'] ?></td>
    <td><?= $row['price'] ?></td>
    <td><?= $row['qty'] ?></td>
    <td><?= $row['total'] ?></td>
    <td>
        <a href="update.php?id=<?= $row['id'] ?>">Edit</a> |
        <a class="delete"
           href="delete.php?id=<?= $row['id'] ?>"
           onclick="return confirm('Are you sure?')">
           Delete
        </a>
    </td>
</tr>
<?php endforeach; ?>
</table>

</div>
</body>
</html>