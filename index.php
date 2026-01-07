<?php 
require 'db/connection.php'; 

$query = "SELECT * FROM students";
$result = mysqli_query($conn, $query);
 
while ($row = mysqli_fetch_assoc($result)) { 
    echo $row['name'] . " - " . $row['email']; 
    echo '<a href="edit.php?id=' . $row['id'] .'">EDIT</a>'; 
    echo ' | '; 
    echo '<a href="delete.php?id=' . $row['id'] .'" onclick="return confirm(\'Yakin mau dihapus?\')">HAPUS</a> <br>'; 
} 
?> 
    
<!DOCTYPE html> 
<html lang="en"> 
    <head> 
        <meta charset="UTF-8"> 
        <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
        <link rel="stylesheet" href="style.css"> 
        <title>Belajar Database</title> 
</head> 
<body> 
    <h1>Form Input Siswa</h1> 
    <form action="create.php" method="POST"> 
        <label>Nama :</label> 
        <input type="text" name="nama"> <br> 
        
        <label>Email :</label> 
        <input type="email" name="email"> <br> 
        
        <label>Umur :</label> 
        <input type="number" name="umur"> <br> 
        
        <label>Alamat :</label> 
        <input type="text" name="alamat"> <br> 
        
        <button type="submit">Simpan</button> 
    </form> 
    
    <h2>Data Siswa</h2> 
    <table border="1" cellpadding="10" cellspacing="0"> 
        <tr> 
            <th>No</th> 
            <th>Nama</th> 
            <th>Email</th> 
            <th>Umur</th> 
            <th>Alamat</th> 
            <th>Aksi</th> 
        </tr> 
        <?php 
        $query = "SELECT * FROM students"; 
        $result = mysqli_query($conn, $query); 
        
        while ($row = mysqli_fetch_assoc($result)) { 
            echo "<tr>"; 
            echo "<td>{$row['id']}</td>"; 
            echo "<td>{$row['name']}</td>"; 
            echo "<td>{$row['email']}</td>"; 
            echo "<td>{$row['age']}</td>"; 
            echo "<td>{$row['address']}</td>"; 
            echo "<td> 
                <a href='edit.php?id={$row['id']}'>EDIT</a> | 
                <a href='delete.php?id={$row['id']}' onclick=\"return confirm('Yakin mau dihapus?')\">HAPUS</a> 
                </td>"; 
            echo "</tr>"; 
        } 
        ?> 
    </table> 
</body> 
</html>