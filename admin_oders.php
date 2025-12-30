
<?php
$conn = new mysqli("localhost","root","","somanet_tech");
$orders = $conn->query("SELECT * FROM orders ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>All Orders</title>
<link rel="icon" type="image/png" sizes="48x48" href="image/somanet_tech.png">
<style>
body{font-family:Segoe UI;background:#f4f6f8}
table{width:100%;border-collapse:collapse;background:#fff}
th,td{padding:10px;border:1px solid #ddd;font-size:14px}
th{background:#1e88e5;color:#fff}
</style>
</head>
<body>

<h2>Customer Orders</h2>

<table>
<tr>
<th>#</th>
<th>Product</th>
<th>Name</th>
<th>Phone</th>
<th>NIDA</th>
<th>Location</th>
<th>Qty</th>
<th>Payment</th>
<th>Date</th>
</tr>

<?php while($o=$orders->fetch_assoc()): ?>
<tr>
<td><?= $o['id'] ?></td>
<td><?= $o['product_name'] ?></td>
<td><?= $o['customer_name'] ?></td>
<td><?= $o['phone'] ?></td>
<td><?= $o['national_id'] ?></td>
<td><?= $o['location'] ?></td>
<td><?= $o['quantity'] ?></td>
<td><?= $o['payment_method'] ?></td>
<td><?= $o['created_at'] ?></td>
</tr>
<?php endwhile; ?>
</table>

</body>
</html>
