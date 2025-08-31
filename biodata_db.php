<?php 
    include_once("koneksi_db.php"); // Include your database connection file

    if (isset($_POST['submit'])) { // Assuming data comes from an HTML form
        $nama_lengkap = $_POST['nama_lengkap'];
        $nim = $_POST['nim'];
        $jenis_kelamin = $_POST['jenis_kelamin'];
        $tanggal_lahir = $_POST['tanggal_lahir'];   

        // Insert data into table
        $result = mysqli_query($mysqli, "INSERT INTO biodata(nama_lengkap,nim,jenis_kelamin,tanggal_lahir) 
        VALUES('$nama_lengkap','$nim', '$jenis_kelamin', '$tanggal_lahir')");

        if ($result) {
            echo "Data added successfully.";
            header("Location: list_biodata.php");
        } else {
            echo "Error: " . mysqli_error($mysqli);
        }
    }
?>

