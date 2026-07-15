<?php
session_start();
include "koneksi.php";

// Ambil data dari form
$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = mysqli_real_escape_string($conn, $_POST['password']);

// Cek username dan password
$query = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username' AND password='$password'");

if(mysqli_num_rows($query) > 0){

    $data = mysqli_fetch_assoc($query);

    $_SESSION['login'] = true;
    $_SESSION['id_admin'] = $data['id'];
    $_SESSION['username'] = $data['username'];

    header("Location: index.php");
    exit;

}else{

    echo "
    <script>
        alert('Username atau Password salah!');
        window.location='login.php';
    </script>
    ";

}
?>