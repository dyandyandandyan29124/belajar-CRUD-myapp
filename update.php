<?php 
require 'db/connection.php'; 

$id = intval($_POST['id']); 
$name = $_POST['nama']; 
$email = $_POST['email']; 
$umur = $_POST['umur']; 
$alamat = $_POST['alamat']; 

$query = "UPDATE students SET name = '$name', email = '$email', age = $umur, address = '$alamat' WHERE id = $id"; 
mysqli_query($conn, $query); 

header("Location: index.php"); 
?>