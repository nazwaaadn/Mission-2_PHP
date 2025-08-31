<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Biodata Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
    <h1>Form Biodata Mahasiswa</h1>
    <a href="biodata_db.php">Kembali</a><br>
    <div class="container">
        <form action="biodata_db.php" method="POST">
            <label for="nama">Nama Lengkap:</label><br>
            <input type="text" id="nama_lengkap" name="nama_lengkap" required><br><br>

            <label for="nim">NIM:</label><br>
            <input type="text" id="nim" name="nim" required><br><br>

            <label for="jenis_kelamin">Jenis Kelamin:</label><br>
            <select id="jenis_kelamin" name="jenis_kelamin" required>
                <option value="">--Pilih Jenis Kelamin--</option>
                <option value="L">Laki-laki</option>
                <option value="P">Perempuan</option>
            </select><br><br>

            <label for="tanggal_lahir">Tanggal Lahir:</label><br>
            <input type="date" id="tanggal_lahir" name="tanggal_lahir" required><br><br>

            <button type="submit" name="submit" value="submit">Submit</button>
        </form>
    </div>
    
</body>
</html>

