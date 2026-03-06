<?php
require 'db.php';
require 'functions.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM transactions WHERE id = :id");
$stmt->execute([':id' => $id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $item = $_POST['item'];
    $price = $_POST['price'];
    $qty = $_POST['qty'];

    if (!validateNumber($price) || !validateNumber($qty)) {
        die("Price and Quantity must not be negative.");
    }

    $total = computeTotal($price, $qty);

    $sql = "UPDATE transactions 
            SET item=:item, price=:price, qty=:qty, total=:total
            WHERE id=:id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':item' => $item,
        ':price' => $price,
        ':qty' => $qty,
        ':total' => $total,
        ':id' => $id
    ]);

    redirect("read.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Update Transaction</title>

<style>
body {
    font-family: Arial;
    background:#f4f6f9;
    padding:40px;
}
.container {
    width:500px;
    margin:auto;
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0 4px 15px rgba(0,0,0,0.1);
}
h2 { text-align:center; }
input {
    width:100%;
    padding:10px;
    margin:10px 0;
    border:1px solid #ccc;
    border-radius:6px;
}
button {
    background:#28a745;
    color:white;
    padding:10px;
    border:none;
    border-radius:6px;
    cursor:pointer;
}
button:hover { background:#1e7e34; }
</style>

</head>
<body>

<div class="container">
<h2>Update Transaction</h2>

<form method="post">
    Item:
    <input type="text" name="item" value="<?= $data['item'] ?>" required>

    Price:
    <input type="number" name="price" value="<?= $data['price'] ?>" required>

    Qty:
    <input type="number" name="qty" value="<?= $data['qty'] ?>" required>

    <button type="submit">Update</button>
</form>
</div>

</body>
</html>