<?php
// Mengambil angka bulan saat ini (1 sampai 12)
$bulan_saat_ini = date("n");

// Mengambil nama bulan saat ini untuk ditampilkan
$nama_bulan = date("F");

// Variabel untuk menyimpan jumlah hari
$jumlah_hari = 0;

// Menggunakan SWITCH untuk menentukan jumlah hari
switch ($bulan_saat_ini) {
    case 1:  // Januari
    case 3:  // Maret
    case 5:  // Mei
    case 7:  // Juli
    case 8:  // Agustus
    case 10: // Oktober
    case 12: // Desember
        $jumlah_hari = 31;
        break;
        
    case 4:  // April
    case 6:  // Juni
    case 9:  // September
    case 11: // November
        $jumlah_hari = 30;
        break;
        
    case 2:  // Februari
        // Cek apakah tahun saat ini adalah tahun kabisat (habis dibagi 4, kecuali habis dibagi 100 tapi tidak habis dibagi 400)
        $tahun_saat_ini = date("Y");
        if (($tahun_saat_ini % 400 == 0) || (($tahun_saat_ini % 4 == 0) && ($tahun_saat_ini % 100 != 0))) {
            $jumlah_hari = 29; // Tahun Kabisat
        } else {
            $jumlah_hari = 28; // Tahun Biasa
        }
        break;
}

// Menampilkan hasil
echo "<h2>Jumlah Hari dalam Bulan Saat Ini</h2>";
echo "Bulan saat ini adalah: " . $nama_bulan . " " . date("Y") . "<br>";
echo "Jumlah hari dalam bulan ini adalah: " . $jumlah_hari . " hari";
?>
