
<?php
// Menyimpan pilihan tema
if (isset($_POST["simpan_tema"])) {

    $temaBaru = $_POST["tema"];

    if (in_array($temaBaru, ["terang", "gelap"])) {
        setcookie("tema", $temaBaru, [
            "expires" => time() + (30 * 24 * 60 * 60),
            "path" => "/",
            "httponly" => true,
            "samesite" => "Lax"
        ]);
    }

    header("Location: " . $_SERVER["PHP_SELF"]);
    exit;
}

// Menghapus cookie tema
if (isset($_POST["reset_tema"])) {

    setcookie("tema", "", [
        "expires" => time() - 3600,
        "path" => "/",
        "httponly" => true,
        "samesite" => "Lax"
    ]);

    header("Location: " . $_SERVER["PHP_SELF"]);
    exit;
}

// Mengambil tema dari cookie
$tema = $_COOKIE["tema"] ?? "terang";

if (!in_array($tema, ["terang", "gelap"])) {
    $tema = "terang";
}
?>

<style>
    body {
        font-family: Arial, sans-serif;
        padding: 20px;
    }

    body.tema-terang {
        background-color: white;
        color: black;
    }

    body.tema-gelap {
        background-color: #222;
        color: white;
    }

    .pengaturan {
        padding: 15px;
        border: 1px solid gray;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    button, select {
        padding: 8px;
        margin: 5px;
    }

    a {
        color: inherit;
    }
</style>

<body class="tema-<?php echo htmlspecialchars($tema); ?>">

<h3>Pengaturan Tema</h3>

<div class="pengaturan">

    <form method="POST">

        <label>Pilih Tema:</label>

        <select name="tema">
            <option value="terang"
                <?php echo $tema == "terang" ? "selected" : ""; ?>>
                Terang
            </option>

            <option value="gelap"
                <?php echo $tema == "gelap" ? "selected" : ""; ?>>
                Gelap
            </option>
        </select>

        <button type="submit" name="simpan_tema">
            Simpan Tema
        </button>

        <button type="submit" name="reset_tema">
            Reset Tema
        </button>

    </form>

    <p>Tema aktif: <b><?php echo $tema; ?></b></p>
    <p>Cookie berlaku selama 30 hari.</p>

</div>
</body>
