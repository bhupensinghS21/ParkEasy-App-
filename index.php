<?php
include 'db.php';

if($_SERVER["REQUEST_METHOD"]=="POST"){

$name = $_POST["name"];
$vehicle = $_POST["vehicle"];
$slot = $_POST["slot"];

$stmt = $conn->prepare("INSERT INTO bookings(name, vehicle, slot_no) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $vehicle, $slot);
$stmt->execute();

header("Location: index.php?success=1");
exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>ParkEasy</title>
<style>
body{
margin:0;
font-family:Arial;
background:linear-gradient(135deg,#1e3c72,#2a5298);
height:100vh;
display:flex;
justify-content:center;
align-items:center;
}
.box{
background:white;
padding:30px;
width:420px;
border-radius:15px;
box-shadow:0 10px 25px rgba(0,0,0,.2);
}
input,select,button{
width:100%;
padding:12px;
margin-bottom:15px;
}
button{
background:#2a5298;
color:white;
border:none;
cursor:pointer;
}
.success{
color:green;
font-weight:bold;
}
a{
text-decoration:none;
}
</style>
</head>
<body>
<div class="box">

<h1>ParkEasy</h1>

<?php if(isset($_GET["success"])) echo "<p class='success'>Booking Saved</p>"; ?>

<form method="POST">
<input type="text" name="name" placeholder="Name" required>
<input type="text" name="vehicle" placeholder="Vehicle Number" required>

<select name="slot">
<option>A1</option>
<option>A2</option>
<option>A3</option>
<option>B1</option>
</select>

<button type="submit">Book Slot</button>
</form>

<a href="bookings.php">View Bookings</a>

</div>
</body>
</html>
