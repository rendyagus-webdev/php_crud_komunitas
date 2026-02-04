<?php 
require 'conn.php';

if(isset($_POST["submit"])){
    if(tambah($_POST) > 0){
        echo
        "<script>
        alert('Data berhasil ditambahkan');
        document.location.href = 'index.php';
        </script>
        ";
     
    }else{
      echo 
      "<script>
      alert('Data gagal ditambahkan!!');
      document.location.href = 'tambah.php';
      </script>
      ";
    }
}

?>
<!DOCTYPE html>
<html lang="id">
    <form action="" method="post" enctype="multipart/form-data">
        <label for="name">Nama :</label>
        <input type="text" name="name" id="name"><br>

        <label for="email">E-mail :</label>
        <input type="email" name="email" id="email"><br>
        
        <label for="umur">Umur :</label>
        <input type="text" name="umur" id="umur"><br>

        <label for="jenis_kelamin">Jenis Kelamin :</label>
        <input type="text" name="jenis_kelamin" id="jenis_kelamin"><br>

        <label for="foto">Foto :</label>
        <input type="file" name="foto" id="foto"><br>
        <button type="submit" name="submit">Tambah</button>

    </form>
</html>