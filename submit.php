<?php 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars(trim($_POST['nama']));
    $email = htmlspecialchars(trim($_POST['email']));
    $telepon = htmlspecialchars(trim($_POST['telepon']));
    $message = htmlspecialchars(trim($_POST['pesan']));

    $errors = [];

    if (empty($name)) {
        $errors[] = "Nama tidak boleh kosong.";
    }   

    if (!preg_match("/^[a-zA-Z0-9._%+-]+@gmail\.com$/", $email)) {
        $errors[] = "Email harus menggunakan @gmail.com.";
    }
    
    if (!empty($telepon) && !preg_match("/^[0-9]+$/", $telepon)) {
        $errors[] = "Nomor telepon harus berupa angka.";
    }

    if (!empty($errors) > 0) {
        echo "<h3>Terjadi kesalahan:</h3>";
        echo "<ul>";
        foreach ($errors as $error) {
            echo "<li>$error</li>";
        }   
        echo "</ul>";
        echo "<a href='index.php'>Kembali ke form</a>";
    } else {
        echo "<h2>Terima kasih $name</h2>"; 
        echo "<p>Email: $email</p>";
        echo "<p>Telepon: $telepon</p>";
        echo "<p>Pesan kamu: $message</p>";
    }
} else {
    echo "Metode Request tidak valid";
}
?>



