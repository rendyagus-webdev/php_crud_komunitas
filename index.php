<?php 
require 'conn.php';

$data = query('SELECT * FROM data_anggota');

if(isset($_POST["submit"])){
    $cari = cari($_POST["cari"]);
}

?>
<!DOCTYPE html>
<html lang="id">
    <head>
        <title>komunitas coding</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    </head>
    <body>
        <h1>Data Komunitas Coding</h1>
        <a href="tambah.php">Tambah Data</a> <br><br>

        <form action="" method="post">
            <input type="search" name="cari" id="cari" placeholder="Cari data..." autofocus>
            <button type="submit" class="btn btn-dark" name="submit">Cari</button><br><br>
        </form>
        <table class="table" border= "1" cellspacing="0" cellpadding="10">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Aksi</th>
                    <th>Nama</th>
                    <th>E-mail</th>
                    <th>Umur</th>
                    <th>Jenis Kelamin</th>
                    <th>Foto</th>
                </tr>
            </thead>
            <tbody>
                <?php $i=1; ?>
                <?php foreach($data as $datas) : ?>
                <tr>
                    <th scope="row"><?= $i ?></th>
                    <td>
                        <a href="edit.php?id=<?= $datas["id"] ?>">Edit |</a>
                        <a href="hapus.php?id=<?= $datas["id"] ?>" onclick="return confirm ('yakin ingin dihapus?')">Hapus</a>
                    </td>
                    <td><?= $datas["name"] ?></td>
                    <td><?= $datas["email"] ?></td>
                    <td><?= $datas["umur"] ?></td>
                    <td><?= $datas["jenis_kelamin"] ?></td></td>
                    <td><img width="50px" src="../../image/<?= $datas["foto"] ?>"></td>
                </tr>
                <?php $i++ ?>
                <?php endforeach ?>
            </tbody>

        </table>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    </body>


</html>