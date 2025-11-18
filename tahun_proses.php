<?php
// Cek apakah form sudah disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil nilai tahun dari form dan pastikan itu adalah integer
    $tahun = (int)$_POST['tahun'];

    // Pastikan input adalah tahun yang valid (misalnya, lebih dari 0)
    if ($tahun > 0) {
        
        // Logika Tahun Kabisat
        // Cek (Habis dibagi 400) ATAU (Habis dibagi 4 DAN Tidak habis dibagi 100)
        if (($tahun % 400 == 0) || (($tahun % 4 == 0) && ($tahun % 100 != 0))) {
            $hasil = "$tahun adalah Tahun Kabisat.";
        } else {
            $hasil = "$tahun Bukan Tahun Kabisat.";
        }

    } else {
        $hasil = "Tahun yang dimasukkan tidak valid.";
    }
} else {
    // Jika diakses langsung tanpa submit form
    header("Location: tahun_input.html");
    exit();
}
?>

<html>
<head>
    <title>Hasil Pengecekan Tahun Kabisat</title>
</head>
<body>
    <h2>Hasil Pengecekan</h2>
    <p>
        <?php echo $hasil; ?>
    </p>
    <p><a href="tahun_input.html">Kembali ke Formulir</a></p>
</body>
</html>
