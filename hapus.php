<?php 
require 'conn.php';

$hapus = $_GET["id"];

if(hapus($hapus) > 0){
    echo "<script>alert('Data berhasil dihapus!!');
    document.location.href = 'index.php'; </script>";
}else{
    echo "<script>alert('Data berhasil dihapus!!');
    document.location.href = 'index.php'; </script>";
}

?>