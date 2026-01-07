<?php 
require 'db/connection.php'; 

$id = intval($_GET['id']); 
$query = "DELETE FROM students WHERE id = $id"; 
mysqli_query($conn, $query); 

header("Location: index.php"); 
?>