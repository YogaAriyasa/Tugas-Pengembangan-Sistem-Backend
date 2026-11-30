
<?php
session_start();

$produk = [
    1 => ["nama" => "Buku", "harga" => 15000],
    2 => ["nama" => "Pensil", "harga" => 5000],
    3 => ["nama" => "Tas", "harga" => 75000]
];

$total = 0;
?>

<h2>Keranjang Belanja</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>Produk</th>
        <th>Jumlah</th>
        <th>Harga</th>
        <th>Subtotal</th>
    </tr>

    <?php if (!empty($_SESSION["cart"])): ?>

        <?php foreach ($_SESSION["cart"] as $id => $jumlah): ?>

            <?php
            if (!isset($produk[$id])) continue;

            $nama = $produk[$id]["nama"];
            $harga = $produk[$id]["harga"];
            $subtotal = $harga * $jumlah;
            $total += $subtotal;
            ?>

            <tr>
                <td><?php echo $nama; ?></td>
                <td><?php echo $jumlah; ?></td>
                <td>Rp<?php echo number_format($harga); ?></td>
                <td>Rp<?php echo number_format($subtotal); ?></td>
            </tr>

        <?php endforeach; ?>

    <?php else: ?>

        <tr>
            <td colspan="4">Keranjang masih kosong.</td>
        </tr>

    <?php endif; ?>
</table>

<h3>Total Harga: Rp<?php echo number_format($total); ?></h3>

<a href="index.php">Kembali Belanja</a>
