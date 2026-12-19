<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3e8ff;
            padding: 30px;
        }

        .container {
            max-width: 450px;
            margin: auto;
            padding: 25px;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 14px rgba(107, 33, 168, 0.15);
            border-top: 4px solid #7e22ce;
        }

        h1 {
            color: #581c87;
        }

        input {
            box-sizing: border-box;
            width: 100%;
            padding: 11px;
            margin: 8px 0 16px;
            border: 1px solid #d8b4fe;
            border-radius: 6px;
        }

        input:focus {
            outline: none;
            border-color: #7e22ce;
            box-shadow: 0 0 0 3px rgba(126, 34, 206, 0.15);
        }

        button {
            padding: 11px 18px;
            background: #7e22ce;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background: #6b21a8;
        }

        a {
            color: #7e22ce;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
<div class="container">
    <h1>Edit Produk</h1>

    <form action="index.php?aksi=update" method="POST">
        <input type="hidden" name="id"
               value="<?= $produk['id'] ?>">

        <label>Nama Produk</label>
        <input type="text" name="nama_produk"
               maxlength="100"
               value="<?= htmlspecialchars($produk['nama_produk']) ?>"
               required>

        <label>Harga Produk (Rp)</label>
        <input type="number" name="harga"
               min="0" step="0.01"
               value="<?= $produk['harga'] ?>"
               required>

        <label>Stok Produk</label>
        <input type="number" name="stok"
               min="0" step="1"
               value="<?= $produk['stok'] ?>"
               required>

        <button type="submit">Simpan Perubahan</button>
    </form>

    <p><a href="index.php">← Kembali ke daftar produk</a></p>
</div>
</body>
</html>