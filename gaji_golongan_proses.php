<?php
$upah_lembur = 3000;  // Upah per jam lembur, sama untuk semua golongan
$batas_normal = 48;   // Batas jam kerja normal per minggu

// Cek apakah form sudah disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil nilai dari form
    $jam_kerja = (int)$_POST['jam_kerja'];
    $golongan = $_POST['golongan'];

    $upah_normal_per_jam = 0;
    
    // 1. Tentukan Upah Normal per Jam berdasarkan Golongan menggunakan SWITCH
    switch ($golongan) {
        case 'A':
            $upah_normal_per_jam = 4000;
            break;
        case 'B':
            $upah_normal_per_jam = 5000;
            break;
        case 'C':
            $upah_normal_per_jam = 6000;
            break;
        case 'D':
            $upah_normal_per_jam = 7500;
            break;
        default:
            $hasil = "Golongan karyawan tidak valid.";
            goto end_script; // Langsung loncat ke bagian akhir script HTML
    }
    
    $total_gaji = 0;
    $jam_lembur = 0;
    $gaji_normal = 0;
    $gaji_lembur = 0;

    // 2. Hitung Gaji Normal dan Lembur
    if ($jam_kerja > $batas_normal) {
        // Ada Lembur
        $jam_lembur = $jam_kerja - $batas_normal;
        $jam_normal = $batas_normal;

        $gaji_normal = $jam_normal * $upah_normal_per_jam;
        $gaji_lembur = $jam_lembur * $upah_lembur;
        $total_gaji = $gaji_normal + $gaji_lembur;
        
        $rincian_gaji = "Gaji Pokok ($jam_normal jam x Rp. " . number_format($upah_normal_per_jam, 0) . ") = Rp. " . number_format($gaji_normal, 0) . "<br>";
        $rincian_gaji .= "Gaji Lembur ($jam_lembur jam x Rp. " . number_format($upah_lembur, 0) . ") = Rp. " . number_format($gaji_lembur, 0) . "<br>";

    } else {
        // Tidak Ada Lembur
        $jam_normal = $jam_kerja;
        $total_gaji = $jam_normal * $upah_normal_per_jam;

        $rincian_gaji = "Total Gaji ($jam_normal jam x Rp. " . number_format($upah_normal_per_jam, 0) . ") = Rp. " . number_format($total_gaji, 0) . "<br>";
    }
    
    $hasil_output = "
        <p>Golongan Karyawan: $golongan</p>
        <p>Jumlah Jam Kerja Seminggu: $jam_kerja jam</p>
        <hr>
        $rincian_gaji
        <h3>Total Upah Diterima: Rp. " . number_format($total_gaji, 0, ',', '.') . "</h3>
    ";

} 
else {
    // Jika diakses langsung tanpa submit form
    header("Location: gaji_golongan_input.html");
    exit();
}

end_script: // Label untuk loncatan dari "goto"
?>

<html>
<head>
    <title>Hasil Perhitungan Gaji Golongan</title>
</head>
<body>
    <h2>Hasil Perhitungan Gaji</h2>
    <?php echo $hasil_output ?? $hasil; ?>
    
    <hr>
    <p><a href="gaji_golongan_input.html">Hitung Gaji Karyawan Lain</a></p>
</body>
</html>
