<?php include 'koneksi.php';  
$id = $_GET['id']; 
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM data_mahasiswa WHERE id='$id'")); 
?> 
<!DOCTYPE html> 
<html> 
<head> 
  <title>Edit Mahasiswa</title> 
  <link rel="stylesheet" href="style2.css">
</head> 
<body> 
    
  <h2>Edit Data Mahasiswa</h2> 
  <form method="POST" action=""> 
    Nama  <input type="text" name="nama" value="<?= $data['nama'] ?>"><br><br> 
    NIM  <input type="text" name="nim" value="<?= $data['nim'] ?>"><br><br> 
    Program Studi  <input type="text" name="prodi" value="<?= $data['prodi'] ?>"><br><br> 
    Fakultas  <input type="text" name="fakultas" value="<?= $data['fakultas'] ?>"><br><br> 
    Dosen Pendamping  <input type="text" name="dosen_pendamping" value="<?= $data['dosen_pendamping'] ?>"><br><br> 
    <input type="submit" name="update" value="Update"> 
  </form> 

  <?php 
  if(isset($_POST['update'])){ 
    $nama = $_POST['nama']; 
    $nim = $_POST['nim']; 
    $prodi = $_POST['prodi']; 
    $fakultas = $_POST['fakultas']; 
    $dosen_pendamping = $_POST['dosen_pendamping']; 
    $query = mysqli_query($koneksi, "UPDATE data_mahasiswa SET nama='$nama',nim='$nim', prodi='$prodi', fakultas='$fakultas', dosen_pendamping='$dosen_pendamping' WHERE id='$id'"); 
    if($query){ 
      echo "<script>alert('Data berhasil diupdate');window.location='index.php'</script>"; 
    } 
  } 
  ?> 
</body> 
</html> 
