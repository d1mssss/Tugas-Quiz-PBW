<?php include 'koneksi.php'; ?> 
<!DOCTYPE html> 
<html> 
<head> 
  <title>Tambah Mahasiswa</title> 
  <link rel="stylesheet" href="style2.css">
  <script> 
    function validasi() { 
      let nama = document.forms["formTambah"]["nama"].value; 
      let nim = document.forms["formTambah"]["nim"].value; 
      let prodi = document.forms["formTambah"]["prodi"].value; 
      let fakultas = document.forms["formTambah"]["fakultas"].value;
      let dosen_pendamping = document.forms["formTambah"]["dosen_pendamping"].value;
      if (nama == "" || nim == "" || prodi == "" || fakultas == "" || dosen_pendamping == "") { 
        alert("Semua field wajib diisi!"); 
        return false; 
      } 
    } 
  </script> 
</head> 
<body> 
  <h2>Tambah Mahasiswa</h2> 
  <form name="formTambah" method="POST" action="" onsubmit="return validasi()"> 
    Nama  <input type="text" name="nama"><br><br> 
    NIM  <input type="text" name="nim"><br><br> 
    Program Studi  <input type="text" name="prodi"><br><br> 
    Fakultas  <input type="text" name="fakultas"><br><br> 
    Dosen Pendamping   <input type="text" name="dosen_pendamping"><br><br> 
    <input type="submit" name="simpan" value="Simpan"> 
  </form> 
  <?php 
  if(isset($_POST['simpan'])){ 
    $nama = $_POST['nama']; 
    $nim = $_POST['nim']; 
    $prodi = $_POST['prodi']; 
    $fakultas = $_POST['fakultas']; 
    $dosen_pendamping = $_POST['dosen_pendamping']; 
    $query = mysqli_query($koneksi, "INSERT INTO data_mahasiswa (nama, nim, prodi, fakultas, dosen_pendamping) 
    VALUES ('$nama', '$nim', '$prodi', '$fakultas', '$dosen_pendamping')");
    if($query){ 
      echo "<script>alert('Data berhasil ditambahkan');window.location='index.php'</script>"; 
    } 
  } 
  ?> 
</body> 
</html> 