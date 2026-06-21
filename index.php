<?php
$menuKantin = [
    [
        "nama" => "Nasi Goreng",
        "harga" => 12000,
        "kategori" => "Makanan"
    ],
    [
        "nama" => "Mie Ayam",
        "harga" => 10000,
        "kategori" => "Makanan"
    ],
    [
        "nama" => "Ayam Geprek",
        "harga" => 15000,
        "kategori" => "Makanan"
    ],
    [
        "nama" => "Es Teh",
        "harga" => 4000,
        "kategori" => "Minuman"
    ],
    [
        "nama" => "Es Jeruk",
        "harga" => 5000,
        "kategori" => "Minuman"
    ]
];

function formatRupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

function hitungSubtotal($harga, $jumlah) {
    return $harga * $jumlah;
}

function hitungDiskon($total) {
    if ($total >= 50000) {
        return $total * 0.10;
    } elseif ($total >= 30000) {
        return $total * 0.05;
    } else {
        return 0;
    }
}

function hitungTotalBayar($total, $diskon) {
    return $total - $diskon;
}

$totalBelanja = 0;
$detailBelanja = [];
$diskon = 0;
$totalBayar = 0;

if (isset($_POST['hitung'])) {
    foreach ($menuKantin as $index => $menu) {
        $jumlah = isset($_POST['jumlah'][$index]) ? (int) $_POST['jumlah'][$index] : 0;

        if ($jumlah > 0) {
            $subtotal = hitungSubtotal($menu['harga'], $jumlah);
            $totalBelanja += $subtotal;

            $detailBelanja[] = [
                "nama" => $menu['nama'],
                "harga" => $menu['harga'],
                "jumlah" => $jumlah,
                "subtotal" => $subtotal
            ];
        }
    }

    $diskon = hitungDiskon($totalBelanja);
    $totalBayar = hitungTotalBayar($totalBelanja, $diskon);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Aplikasi Kasir Kantin</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 850px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        h1, h2 {
            text-align: center;
            color: #2E5077;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 18px;
        }

        th {
            background: #2E5077;
            color: white;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        input[type="number"] {
            width: 70px;
            padding: 6px;
        }

        button {
            margin-top: 20px;
            background: #2E5077;
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 15px;
        }

        button:hover {
            background: #1d3557;
        }

        .total-box {
            margin-top: 20px;
            background: #eef6ff;
            padding: 15px;
            border-radius: 10px;
        }

        .info {
            background: #fff7df;
            padding: 12px;
            border-left: 5px solid #f1c40f;
            margin-top: 15px;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Aplikasi Kasir Kantin Sederhana</h1>

    <div class="info">
        <strong>Keterangan:</strong>  
        Aplikasi ini menggunakan array untuk menyimpan data menu kantin dan function untuk menghitung subtotal, diskon, total bayar, serta format rupiah.
    </div>

    <form method="POST">
        <table>
            <tr>
                <th>No</th>
                <th>Nama Menu</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Jumlah Beli</th>
            </tr>

            <?php foreach ($menuKantin as $index => $menu): ?>
                <tr>
                    <td><?= $index + 1; ?></td>
                    <td><?= htmlspecialchars($menu['nama']); ?></td>
                    <td><?= htmlspecialchars($menu['kategori']); ?></td>
                    <td><?= formatRupiah($menu['harga']); ?></td>
                    <td>
                        <input type="number" name="jumlah[<?= $index; ?>]" min="0" value="0">
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>

        <button type="submit" name="hitung">Hitung Total Belanja</button>
    </form>

    <?php if (isset($_POST['hitung'])): ?>
        <h2>Hasil Perhitungan</h2>

        <?php if (count($detailBelanja) > 0): ?>
            <table>
                <tr>
                    <th>No</th>
                    <th>Menu Dibeli</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>

                <?php foreach ($detailBelanja as $index => $item): ?>
                    <tr>
                        <td><?= $index + 1; ?></td>
                        <td><?= htmlspecialchars($item['nama']); ?></td>
                        <td><?= formatRupiah($item['harga']); ?></td>
                        <td><?= $item['jumlah']; ?></td>
                        <td><?= formatRupiah($item['subtotal']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>

            <div class="total-box">
                <p><strong>Total Belanja:</strong> <?= formatRupiah($totalBelanja); ?></p>
                <p><strong>Diskon:</strong> <?= formatRupiah($diskon); ?></p>
                <p><strong>Total Bayar:</strong> <?= formatRupiah($totalBayar); ?></p>
            </div>
        <?php else: ?>
            <p style="color:red; text-align:center;">Belum ada menu yang dipilih.</p>
        <?php endif; ?>
    <?php endif; ?>
</div>

</body>
</html>