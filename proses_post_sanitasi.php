<?php
function bersihkan($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    $nim = $nama = $umur = $tempat_lahir = $tanggal_lahir = $no_hp = $alamat = $email = $kota = $jk = $status = $hobi_output = "-";
} else {
    $nim            = bersihkan($_POST['nim'] ?? '');
    $nama           = bersihkan($_POST['nama'] ?? '');
    $umur           = bersihkan($_POST['umur'] ?? '');
    $tempat_lahir   = bersihkan($_POST['tempat_lahir'] ?? '');
    $tanggal_lahir  = bersihkan($_POST['tanggal_lahir'] ?? '');
    $no_hp          = bersihkan($_POST['no_hp'] ?? '');
    $alamat         = bersihkan($_POST['alamat'] ?? '');
    $email          = bersihkan($_POST['email'] ?? '');
    
    $kota = bersihkan($_POST['kota'] ?? '');
    
    $jk = isset($_POST['jk']) ? bersihkan($_POST['jk']) : "-";
    
    $status = isset($_POST['status']) ? bersihkan($_POST['status']) : "-";
    
    $hobi_list = [];
    if (!empty($_POST['hobi']) && is_array($_POST['hobi'])) {
        foreach($_POST['hobi'] as $h) {
            $hobi_list[] = bersihkan($h);
        }
    }
    $hobi_output = implode(", ", $hobi_list);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Data POST</title>
    <link rel="stylesheet" href="style/proses.css">
</head>
<body>
    <div class="container">
        <h2>Hasil Input Data Mahasiswa (Metode POST + Sanitasi)</h2>
        
        <div class="result-box">
            <p><b>NIM           </b> : <?= $nim ?></p>
            <p><b>Nama          </b> : <?= $nama ?></p>
            <p><b>Umur          </b> : <?= $umur ?> Tahun</p>
            <p><b>Tempat Lahir  </b> : <?= $tempat_lahir ?></p>
            <p><b>Tanggal Lahir </b> : <?= $tanggal_lahir ?></p>
            <p><b>No HP         </b> : <?= $no_hp ?></p>
            <p><b>Alamat        </b> : <?= $alamat ?></p>
            
            <p><b>Kota</b> :
            <?php
            if (empty($kota) || $kota == "-") {
                echo "-";
            } elseif ($kota == "Semarang") {
                echo "Semarang";
            } elseif ($kota == "Solo") {
                echo "Solo";
            } elseif ($kota == "Salatiga") {
                echo "Salatiga";
            } elseif ($kota == "Kudus") {
                echo "Kudus";
            } elseif ($kota == "Brebes") {
                echo "Brebes";
            } elseif ($kota == "Demak") {
                echo "Demak";
            } else {
                echo $kota; 
            }
            ?>
            </p>
            
            <p><b>Jenis Kelamin</b> : <?= $jk ?></p>
            <p><b>Status</b> : <?= $status ?></p>
            <p><b>Hobi</b> : <?= $hobi_output ?></p>
            <p><b>Email</b> : <?= $email ?></p>
        </div>
        
        <?php if ($_SERVER["REQUEST_METHOD"] != "POST"): ?>
            <div style="text-align: center; margin-top: 20px;">
                <a href="F_POST.php" style="padding: 10px 20px; background-color: #007bff; color: white; text-decoration: none; border-radius: 5px;">Isi Formulir</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>