<?php 

// Program PHP: Struktur Seleksi
// Menentukan kelulusan berdasarkan nilai
$nilai = 75; // Nilai yang akan dievaluasi
echo "Nilai Anda: $nilai<br>";
if ($nilai >= 80) {
    print "Selamat, Anda lulus dengan nilai A.<br>";
} elseif ($nilai >= 65) {
    print "Selamat, Anda lulus dengan nilai B.<br>";
} elseif ($nilai >= 50) {
    print "Selamat, Anda lulus dengan nilai C.<br>";
} elseif ($nilai >= 30) {
    print "Anda lulus dengan nilai D.<br>";
} else {
    print "Maaf, Anda tidak lulus.<br>";
}

?>