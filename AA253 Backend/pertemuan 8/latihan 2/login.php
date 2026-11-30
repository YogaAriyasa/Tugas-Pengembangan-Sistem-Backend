
<?php
session_start();

// Simulasi proses login
if (isset($_POST["login"])) {
    $username = $_POST["username"];
    $password = $_POST["password"];

    if ($username == "admin" && $password == "12345") {
        echo "Login berhasil!";
        exit;
    } else {
        $_SESSION["flash"] = "Username atau password salah!";
        header("Location: login.php");
        exit;
    }
}

// Ambil pesan error
$pesan = $_SESSION["flash"] ?? null;

// Hapus pesan setelah diambil
unset($_SESSION["flash"]);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

    <h2>Form Login</h2>

    <?php if ($pesan): ?>
        <p style="color: red;">
            <?php echo $pesan; ?>
        </p>
    <?php endif; ?>

    <form method="POST">
        Username:
        <input type="text" name="username" required>
        <br><br>

        Password:
        <input type="password" name="password" required>
        <br><br>

        <button type="submit" name="login">
            Login
        </button>
    </form>

</body>
</html>
