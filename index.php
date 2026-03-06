<!DOCTYPE html>
<html>
<head>
<title>Add Transaction</title>

<style>
body {
    font-family: Arial;
    background: #f4f6f9;
    padding: 40px;
}
.container {
    width: 500px;
    margin: auto;
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}
h2 { text-align:center; margin-bottom:20px; }
input {
    width:100%;
    padding:10px;
    margin:10px 0;
    border:1px solid #ccc;
    border-radius:6px;
}
button {
    background:#007bff;
    color:white;
    padding:10px;
    border:none;
    border-radius:6px;
    cursor:pointer;
}
button:hover { background:#0056b3; }
a { text-decoration:none; color:#007bff; font-weight:bold; }
</style>

</head>
<body>

<div class="container">
<h2>Add Transaction</h2>

<form method="post" action="create.php">
    Item:
    <input type="text" name="item" required>

    Price:
    <input type="number" name="price" required>

    Qty:
    <input type="number" name="qty" required>

    <button type="submit">Save</button>
</form>

<br>
<a href="read.php">View Transactions</a>
</div>

</body>
</html>