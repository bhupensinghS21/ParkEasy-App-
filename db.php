<?php
$conn = new mysqli(
"parkeasy-1.ctw08k8oq194.ap-south-1.rds.amazonaws.com",
"admin",
"solutionara123",
"parkeasydb"
);

if ($conn->connect_error) {
    die("DB Connection Failed");
}
?>
