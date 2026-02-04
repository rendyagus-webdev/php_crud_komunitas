<?php 
require 'conn.php';
$id = $_GET["id"];
$edit = query("SELECT * FROM data_anggota WHERE id = $id")[0];



if(isset($_POST["submit"])){
    if(edit($_POST) > 0){
        echo " <script>alert('Data berhasil di ubah!!');
        document.location.href = 'index.php';
        </script>";
    }else{
        echo " <script>alert('Data gagal di ubah!!');
        document.location.href = 'edit.php';
        </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<form action="" method="post" enctype="multipart/form-data">

        <input type="hidden" name="id" id="id" value="<?= $edit["id"] ?>">
        <input type="hidden" name="gambarlama" id="gambarlama" value="<?= $edit["foto"] ?>">
        
        <label for="name">Nama :</label>
        <input type="text" name="name" id="name" value="<?= $edit["name"] ?>"><br>

        <label for="email">E-mail :</label>
        <input type="email" name="email" id="email" value="<?= $edit["email"] ?>"><br>
        
        <label for="umur">Umur :</label>
        <input type="text" name="umur" id="umur" value="<?= $edit["umur"] ?>"><br>

        <label for="jenis_kelamin">Jenis Kelamin :</label>
        <input type="text" name="jenis_kelamin" id="jenis_kelamin" value="<?= $edit["jenis_kelamin"] ?>"><br>

        <label for="foto">Foto :</label><br>
        <img width="50px" src="../../image/<?= $edit["foto"] ?>">
        <input type="file" name="foto" id="foto" value="<?= $edit["foto"] ?>"><br>

        <button type="submit" name="submit">Tambah</button>

</form>
</html>