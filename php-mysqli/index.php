<?php include 'koneksi.php'; ?> 
<link rel="stylesheet" href="style.css">
<!DOCTYPE html> 
<html> 
<head> 
  <title>Data Mahasiswa</title> 
</head> 
<body> 
  <h2>Data Mahasiswa</h2> 
  <a href="tambah.php">Tambah Mahasiswa</a> 
  <table border="1" cellpadding="8" cellspacing="0"> 
    <tr> 
      <th>Nama</th><th>NIM</th><th>Program Studi</th><th>Fakultas</th><th>Dosen Pendamping</th><th>Action</th>
    </tr> 
    <?php 
    $no = 1; 
    $query = mysqli_query($koneksi, "SELECT * FROM data_mahasiswa"); 
    while($data = mysqli_fetch_assoc($query)){ 
      echo "<tr> 
              <td>{$data['nama']}</td> 
              <td>{$data['nim']}</td> 
              <td>{$data['prodi']}</td> 
              <td>{$data['fakultas']}</td> 
              <td>{$data['dosen_pendamping']}</td> 
              <td> 
                <a href='edit.php?id={$data['id']}'>Edit</a> | 
                <a href='hapus.php?id={$data['id']}' onclick='return confirm(\"Yakin hapus data?\")'>Hapus</a> 
              </td> 
            </tr>"; 
      $no++; 
    }  
    ?> 
  </table> 
</body> 
</html> 