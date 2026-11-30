
<?php
session_start();
require_once "connection.php";

if (isset($_SESSION["user"])) {
    header("Location: beranda.php");
    exit;
}

if (isset($_POST["login"])) {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $stmt = $conn->prepare(
        "SELECT * FROM users WHERE username = ?"
    );
    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user["password"])) {

        session_regenerate_id(true);

        $_SESSION["user"] = [
            "username" => $user["username"],
            "role" => $user["role"]
        ];

        header("Location: beranda.php");
        exit;

    } else {
        $_SESSION["flash"] = "Username atau password salah!";
        header("Location: login.php");
        exit;
    }
}

$pesan = $_SESSION["flash"] ?? null;
unset($_SESSION["flash"]);
?>

<h2>Login Pengguna</h2>

<?php if ($pesan): ?>
    <p style="color:red;">
        <?php echo htmlspecialchars($pesan); ?>
    </p>
<?php endif; ?>

<form method="POST">
    Username:
    <input type="text" name="username" required>
    <br><br>

    Password:
    <input type="password" name="password" required>
    <br><br>

    <button type="submit" name="login">Login</button>
</form>
