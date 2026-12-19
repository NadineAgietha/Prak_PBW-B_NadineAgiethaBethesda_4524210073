<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
</head>
<body>
    <h2>Data Mahasiswa</h2>
    <a href="/mahasiswa/tambah">Tambah Mahasiswa</a>
    <br><br>
    <table border="1">
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Prodi</th>
            <th>IPK</th>
        </tr>
        <?php foreach ($mahasiswa as $mhs): ?>
        <tr>
            <td><?= esc($mhs['nim']); ?></td>
            <td><?= esc($mhs['nama']); ?></td>
            <td><?= esc($mhs['prodi']); ?></td>
            <td><?= esc($mhs['ipk']); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>