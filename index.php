<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tugas Lab PHP</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f9f9f9; }
        h2 { color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 5px; }
        table { border-collapse: collapse; width: 60%; margin-top: 10px; }
        th, td { border: 1px solid #999; padding: 8px; text-align: center; }
        th { background: #3498db; color: white; }
        .hasil { background: #ecf0f1; padding: 10px; border-radius: 8px; margin-top: 10px; }
        form { margin-top: 15px; background: #fff; padding: 15px; border-radius: 8px; width: 300px; }
        input { padding: 6px; width: 90%; margin-bottom: 10px; }
        button { padding: 8px 12px; background: #3498db; border: none; color: white; border-radius: 4px; cursor: pointer; }
        button:hover { background: #2980b9; }
    </style>
</head>
<body>

<h1>Tugas Lab PHP Siswa</h1>

<!-- ===================== 1. Hitung Rata-rata ===================== -->
<h2>1. Menghitung Rata-rata dari 3 Nilai Ujian</h2>
<?php
$nilai1 = 80;
$nilai2 = 90;
$nilai3 = 85;
$rata_rata = ($nilai1 + $nilai2 + $nilai3) / 3;
?>
<div class="hasil">
    Nilai 1: <?= $nilai1 ?><br>
    Nilai 2: <?= $nilai2 ?><br>
    Nilai 3: <?= $nilai3 ?><br>
    <b>Rata-rata:</b> <?= number_format($rata_rata, 2) ?>
</div>

<!-- ===================== 2. Bilangan Prima ===================== -->
<h2>2. Mengecek Bilangan Prima</h2>
<?php
function cekPrima($angka) {
    if ($angka <= 1) return false;
    for ($i = 2; $i <= sqrt($angka); $i++) {
        if ($angka % $i == 0) return false;
    }
    return true;
}
$angka = 17;
?>
<div class="hasil">
    <?php
    if (cekPrima($angka)) {
        echo "$angka adalah bilangan prima";
    } else {
        echo "$angka bukan bilangan prima";
    }
    ?>
</div>

<!-- ===================== 3. Array Asosiatif Teman ===================== -->
<h2>3. Data 5 Teman dalam Tabel HTML</h2>
<?php
$teman = [
    ["nama" => "Dela", "umur" => 17, "hobi" => "Membaca"],
    ["nama" => "Kartika", "umur" => 18, "hobi" => "Bernyanyi"],
    ["nama" => "Leyza", "umur" => 17, "hobi" => "Bermain bola"],
    ["nama" => "Herina", "umur" => 19, "hobi" => "Menulis"],
    ["nama" => "Carisa", "umur" => 18, "hobi" => "Bermain game"]
];
?>
<table>
    <tr>
        <th>Nama</th>
        <th>Umur</th>
        <th>Hobi</th>
    </tr>
    <?php foreach ($teman as $t): ?>
        <tr>
            <td><?= $t["nama"] ?></td>
            <td><?= $t["umur"] ?></td>
            <td><?= $t["hobi"] ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<!-- ===================== 4. Hitung BMI ===================== -->
<h2>4. Hitung BMI (Body Mass Index)</h2>
<form method="post">
    <label>Berat Badan (kg):</label><br>
    <input type="number" name="berat" step="0.1" required><br>
    <label>Tinggi Badan (cm):</label><br>
    <input type="number" name="tinggi" step="0.1" required><br>
    <button type="submit" name="hitung_bmi">Hitung BMI</button>
</form>

<?php
if (isset($_POST['hitung_bmi'])) {
    $berat = $_POST['berat'];
    $tinggi = $_POST['tinggi'] / 100; // ubah cm ke meter
    $bmi = $berat / ($tinggi * $tinggi);

    echo "<div class='hasil'>";
    echo "BMI Anda adalah: " . number_format($bmi, 2) . "<br>";

    if ($bmi < 18.5) {
        echo "Kategori: Kekurangan berat badan";
    } elseif ($bmi < 24.9) {
        echo "Kategori: Normal";
    } elseif ($bmi < 29.9) {
        echo "Kategori: Kelebihan berat badan";
    } else {
        echo "Kategori: Obesitas";
    }
    echo "</div>";
}
?>

</body>
</html>
