
<?php
$consent = isset($_COOKIE['consent']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cookie Consent</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 30px;
        }

        .banner {
            background-color: #eeeeee;
            border: 1px solid #cccccc;
            padding: 20px;
            border-radius: 8px;
            max-width: 500px;
        }

        button {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<h2>Selamat Datang!</h2>

<?php if (!$consent): ?>
    <div class="banner">
        <h3>Persetujuan Cookie</h3>
        <p>
            Website ini menggunakan cookie untuk
            meningkatkan pengalaman pengguna.
        </p>

        <form action="setuju.php" method="POST">
            <button type="submit">Setuju</button>
        </form>
    </div>
<?php else: ?>
    <p>Terima kasih, persetujuan cookie Anda sudah tersimpan.</p>
<?php endif; ?>

</body>
</html>
