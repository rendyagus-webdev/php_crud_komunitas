<?php 
$conn = mysqli_connect('localhost','root','','anggota_komunitas');

function query($query){
    global $conn;

    $result = mysqli_query($conn,$query);
    $rows = [];

    while($row = mysqli_fetch_assoc($result)){
        $rows[] = $row;
    } 
    return $rows;
}
function tambah($tambah){
    global $conn;

    $name =htmlspecialchars($tambah['name']);
    $email =htmlspecialchars($tambah['email']);
    $jenis =htmlspecialchars($tambah['jenis_kelamin']);
    $umur =htmlspecialchars($tambah['umur']);
    $foto =upload();

    if(!$foto){
        return false;
    }

    $query = " INSERT INTO data_anggota
      VALUES ('','$name','$email','$jenis','$umur','$foto')";

    mysqli_query($conn,$query);

    return mysqli_affected_rows($conn);
}

function upload(){
    $namaFile = $_FILES['foto']['name'];
    $size = $_FILES['foto']['size'];
    $error = $_FILES['foto']['error'];
    $tmpName = $_FILES['foto']['tmp_name'];

    if($error == 4){
        echo
        "<script>
            alert('Pilih gambar terlebih dahulu')
        </script>";

        return false;
    }
    $ekstensiGambarValid  = ['jpg','jpeg','png'];
    $ekstensiGambar = explode('.',$namaFile);

    $ekstensiGambar = strtolower(end($ekstensiGambar));

    if(!in_array($ekstensiGambar,$ekstensiGambarValid)){
        echo "
        <script>
            alert('Masuka gambar yang valid!!')
        </script>";

        return false;
    }

    if($size > 1000000){
        echo
          "<script>
            alert('Ukuran gambar terlalu besar')
          </script>";

        return false;
    }

    $namaFileBaru = uniqid();
    $namaFileBaru .= ',';
    $namaFileBaru .= $ekstensiGambar;
 
    move_uploaded_file($tmpName,'../../image/'.$namaFileBaru);
    
    return $namaFileBaru;
}
function edit($edit){
    global $conn;

    $id = $edit["id"];
    $name =htmlspecialchars($edit['name']);
    $email =htmlspecialchars($edit['email']);
    $jenis =htmlspecialchars($edit['jenis_kelamin']);
    $umur =htmlspecialchars($edit['umur']);
    $fotolama =htmlspecialchars($edit["gambarlama"]);

    if($_FILES["gambarlama"]["error"] == 4 ){
        $foto = $fotolama;
    }else{
        $foto  = upload();
    }

    $query = ("UPDATE data_anggota  SET
                        name = '$name',
                        email = '$email',
                        jenis_kelamin = '$jenis',
                        umur = '$umur',
                        foto = '$foto'
                WHERE id = $id");

    mysqli_query($conn,$query);
    return mysqli_affected_rows($conn);
}
function hapus($hapus){
    global $conn;
    
    mysqli_query($conn,"DELETE FROM  data_anggota WHERE id = $hapus");

    return mysqli_affected_rows($conn);
}

function cari($cari){
    global $conn;
    $query = "SELECT * FROM data_anggota WHERE 
            name
            LIKE '%$cari%' ";

    return query($query);
}
?>