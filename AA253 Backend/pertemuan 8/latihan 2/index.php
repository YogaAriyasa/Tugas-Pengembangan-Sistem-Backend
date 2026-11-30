
<?php
session_start();

if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

$produk = [
    1 => ["nama" => "Buku", "harga" => 15000],
    2 => ["nama" => "Pensil", "harga" => 5000],
    3 => ["nama" => "Tas", "harga" => 75000]
];

if (isset($_POST["tambah"])) {
    $id = $_POST["id"];
    $jumlah = (int) $_POST["jumlah"];

    if (isset($produk[$id]) && $jumlah > 0) {
        if (isset($_SESSION["cart"][$id])) {
            $_SESSION["cart"][$id] += $jumlah;
        } else {
            $_SESSION["cart"][$id] = $jumlah;
        }
    }
}
?>

<h2>Daftar Produk</h2>

<?php foreach ($produk as $id => $item): ?>
    <form method="POST">
        <p>
            <?php echo $item["nama"]; ?>
            - Rp<?php echo number_format($item["harga"]); ?>
        </p>

        <input type="hidden" name="id"
               value="<?php echo $id; ?>">

        <input type="number" name="jumlah"
               value="1" min="1">

        <button type="submit" name="tambah">
            Tambah ke Keranjang
        </button>
    </form>
<?php endforeach; ?>

<br>
<a href="cart.php">Lihat Keranjang</a>
