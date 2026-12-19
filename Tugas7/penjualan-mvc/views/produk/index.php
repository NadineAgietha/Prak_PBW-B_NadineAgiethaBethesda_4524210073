<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3e8ff;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: #ffffff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 14px rgba(107, 33, 168, 0.15);
            border-top: 4px solid #7e22ce;
        }

        h1 {
            color: #581c87;
        }

        .tambah {
            display: inline-block;
            background: #7e22ce;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 6px;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .tambah:hover {
            background: #6b21a8;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #e9d5ff;
            text-align: left;
        }

        th {
            background: #581c87;
            color: white;
        }

        tr:hover td {
            background: #faf5ff;
        }

        .edit {
            color: #7e22ce;
            font-weight: bold;
            text-decoration: none;
        }

        .edit:hover {
            color: #581c87;
            text-decoration: underline;
        }

        .kosong {
            text-align: center;
            color: #6b21a8;
        }

        .pesan {
            color: #15803d;
            background: #dcfce7;
            padding: 10px 14px;
            border-radius: 6px;
            border-left: 4px solid #16a34a;
        }
    </style>
</head>

<body>
<div class="container">
    <h1>Daftar Produk</h1>
    <p>Kelola data produk penjualan dengan mudah.</p>

    <?php if (isset($_GET['pesan'])): ?>
        <p class="pesan">
            <?= $_GET['pesan'] == 'tambah'
                ? 'Produk berhasil ditambahkan!'
                : 'Produk berhasil diperbarui!' ?>
        </p>
    <?php endif; ?>

    <a class="tambah" href="index.php?aksi=create">
        + Tambah Produk
    </a>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
        <?php if (count($produk) > 0): ?>
            <?php foreach ($produk as $i => $p): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td>
                        <?= htmlspecialchars($p['nama_produk']) ?>
                    </td>
                    <td>
                        Rp <?= number_format($p['harga'], 0, ',', '.') ?>
                    </td>
                    <td><?= $p['stok'] ?></td>
                    <td>
                        <a class="edit"
                           href="index.php?aksi=edit&id=<?= $p['id'] ?>">
                            Edit
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="5" class="kosong">
                    Belum ada data produk.
                </td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>