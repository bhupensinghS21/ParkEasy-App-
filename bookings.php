<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
<title>Bookings</title>
<style>
body{
font-family:Arial;
padding:40px;
background:#f4f4f4;
}
table{
width:100%;
border-collapse:collapse;
background:white;
}
th,td{
padding:12px;
border:1px solid #ddd;
}
th{
background:#2a5298;
color:white;
}
</style>
</head>
<body>

<h1>Bookings</h1>
<a href="index.php">Back</a>
<br><br>

<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Vehicle</th>
<th>Slot</th>
<th>Created</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM bookings ORDER BY id DESC");

while($row = $result->fetch_assoc()){
echo "<tr>";
echo "<td>".$row["id"]."</td>";
echo "<td>".$row["name"]."</td>";
echo "<td>".$row["vehicle"]."</td>";
echo "<td>".$row["slot_no"]."</td>";
echo "<td>".$row["created_at"]."</td>";
echo "</tr>";
}
?>

</table>

</body>
</html>

