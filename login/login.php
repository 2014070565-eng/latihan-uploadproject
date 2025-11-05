<?php
session_start();
include 'koneksi.php';

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE username='$username'";
    $result = mysqli_query($koneksi, $query);
    $user = mysqli_fetch_assoc($result);

    if($user && password_verify($password, $user['password'])){
        $_SESSION['username'] = $user['username'];
        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
        header("Location: home.php");
    } else {
        echo "<script>alert('Username atau password salah');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
    <link rel="stylesheet" href=style.css>
</head>
<body>
    <div class="container">
        <h2>Login Form</h2>
        <form method="post">
            <fieldset>
                <table>
                    <tr>
                        <td>
                            <label>Username </label>
                        </td>
                        <td>
                            <label> : </label>
                        </td>
                        <td>
                            <input type="text" name="username" placeholder="Masukkan Username" required>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <label>Password </label>
                        </td>
                        <td>
                            <label> : </label>
                        </td>
                        <td>
                            <input type="password" name="password" placeholder="Masukkan Password" required>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="3" style="text-align: center;">
                            <input type="submit" name="login" value="LOGIN">
                        </td>
                    </tr>
                    <tr>
                        <td colspan="3">
                            <p>Register Akun <a href="register.php">Daftar di sini</a></p>
                        </td>
                    </tr>
                </table>
            </fieldset>
        </form> 
    </div>
</body>
</html>