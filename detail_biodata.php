<?php 
    // Create database connection using config file
    include_once("koneksi_db.php");
    
    // Fetch all users data from database
    $result = mysqli_query($mysqli, "SELECT * FROM biodata where nim='$_GET[nim]'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Biodata Mahasiswa</title>
</head>
<body>
    <h1>List Biodata Mahasiswa</h1>
    <a href="list_biodata.php">Kembali</a>
    <br><br>

    <table border="1" cellpadding="10">
        <tr>
            <th>NIM</th>
            <th>Nama Lengkap</th>
            <th>Jenis Kelamin</th>
            <th>Tanggal Lahir</th>
            <th>Aksi</th>

        </tr>
        <?php
            while($user_data = mysqli_fetch_array($result)) {         
                echo "<tr>";
                echo "<td>".$user_data['nim']."</td>";
                echo "<td>".$user_data['nama_lengkap']."</td>";  
                echo "<td>".$user_data['jenis_kelamin']."</td>";
                echo "<td>".$user_data['tanggal_lahir']."</td>";
                echo "<td><a href='detail_biodata.php?nim=$user_data[nim]'>detail</a></td></tr>";        
            }
        ?>

    </table>
</body>
</html>