<?php
// Aturan Gaji
$upah_normal = 2000;  // Upah per jam normal
$upah_lembur = 3000;  // Upah per jam lembur
$batas_normal = 48;   // Batas jam kerja normal per minggu

// Cek apakah form sudah disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil nilai jam kerja dari form
    $jam_kerja = (int)$_POST['jam_kerja'];
    
    $total_gaji = 0;
    $jam_lembur = 0;
    $gaji_normal = 0;
    $gaji_lembur = 0;

    if ($jam_kerja > $batas_normal) {
        // Ada Lembur
        $jam_lembur = $jam_kerja - $batas_normal;
        $jam_normal = $batas_normal;

        // Hitung Gaji Normal
        $gaji_normal = $jam_normal * $upah_normal;
        
        // Hitung Gaji Lembur
        $gaji_lembur = $jam_lembur * $upah_lembur;
        
        // Total Gaji
        $total_gaji = $gaji_normal + $gaji_lembur;
        
        $detail = "Jam Normal ($jam_normal jam x Rp. 2.000) = Rp. " . number_format($gaji_normal, 0, ',', '.') . "<br>";
        $detail .= "Jam Lembur ($jam_lembur jam x Rp. 3.000) = Rp. " . number_format($gaji_lembur, 0, ',', '.') . "<br>";

    } 
    else {
        // Tidak Ada Lembur
        $jam_normal = $jam_kerja;
        
        // Total Gaji
        $total_gaji = $jam_normal * $upah_normal;

        $detail = "Jam Kerja Normal ($jam_normal jam x Rp. 2.000) = Rp. " . number_format($total_gaji, 0, ',', '.') . "<br>";
    }
} 
else {
    // Jika diakses langsung tanpa submit form
    header("Location: gaji_input.html");
    exit();
}
?>

<html>
<head>
    <title>Hasil Perhitungan Gaji</title>
</head>
<body>
    <h2>Rincian Gaji Karyawan</h2>
    <p>Jumlah Jam Kerja Seminggu:<?php echo $jam_kerja; ?> jam</p>
    
    <hr>
    
    <?php echo $detail; ?>
    
    <h3>Total Upah Diterima: Rp. <?php echo number_format($total_gaji, 0, ',', '.'); ?></h3>
    
    <hr>
    <p><a href="gaji_input.html">Hitung Gaji Karyawan Lain</a></p>
</body>
</html>
