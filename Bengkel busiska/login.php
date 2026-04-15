<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM user WHERE email='$email' AND password='$password'");
    
    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);

        $_SESSION['email'] = $data['email'];
        $_SESSION['role'] = $data['role'];

        header("Location: user.php");
    } else {
        echo "Login gagal! Silakan register dulu <a href='register.php'>Disini</a>";
    }
}
?>

<form method="POST">
    <h2>Login</h2>
    Email: <input type="text" name="email" required><br>
    Password: <input type="password" name="password" required><br>
    <button name="login">Login</button>
</form>