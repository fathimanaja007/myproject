<?php
$conn = new mysqli("localhost","root","","lostbag_db");
if($conn->connect_error) die("Connection failed: ".$conn->connect_error);

$finder_id = $_POST['finder_id'];
$owner_id = $_POST['owner_id'];

$conn->query("DELETE FROM reported_bags WHERE id=$finder_id");
$conn->query("DELETE FROM reported_bags WHERE id=$owner_id");

echo "<p>Bag successfully marked as received and entries removed!</p>";
echo "<a href='index.html' class='btn'>Back to Home</a>";
?>