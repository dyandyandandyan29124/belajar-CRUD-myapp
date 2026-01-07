<?php 
require 'db/connection.php'; 

$id = intval($_GET['id']); 
$query = "SELECT * FROM students WHERE id = $id"; 
$result = mysqli_query($conn, $query); 
$student = mysqli_fetch_assoc($result); 
?> 
<form action="update.php" method="POST"> 
    <input type="hidden" name="id" value="<?= $student['id']; ?>"> <br> 
    <label>Nama :</label> 
    <input type="text" name="nama" value="<?= $student['name']; ?>"> <br> 
    
    <label>Email :</label> 
    <input type="email" name="email" value="<?= $student['email']; ?>"> <br> 
    
    <label>Umur :</label> 
    <input type="number" name="umur" value="<?= $student['age']; ?>"> <br> 
    
    <label>Alamat :</label>
    <input type="text" name="alamat" value="<?= $student['address']; ?>"> <br> 
    
    <button type="submit">Simpan</button> 
</form>