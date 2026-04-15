<?php
include 'koneksi.php';

if (isset($_POST['register'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // cek email sudah ada atau belum
    $cek = mysqli_query($conn, "SELECT * FROM user WHERE email='$email'");
    
    if (mysqli_num_rows($cek) > 0) {
        echo "Email sudah terdaftar!";
    } else {
        mysqli_query($conn, "INSERT INTO user (email, password, role) VALUES ('$email', '$password', 'pengguna')");
        echo "Register berhasil! <a href='login.php'>Login</a>";
    }
}
?>

<form method="POST">
    <h2>Register</h2>
    Email: <input type="text" name="email" required><br>
    Password: <input type="password" name="password" required><br>
    <button name="register">Daftar</button>
</form>