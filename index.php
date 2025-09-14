<?php
function konversiNilai($angka) {
    if ($angka >= 85) return "A";
    elseif ($angka >= 70) return "B";
    elseif ($angka >= 60) return "C";
    elseif ($angka >= 50) return "D";
    else return "E";
}

$mahasiswa = [
    ["nama"=>"Andi", "nim"=>"21060125140101", "mk"=>"Pengembangan Web", "nilai"=>88],
    ["nama"=>"Budi", "nim"=>"21060125140205", "mk"=>"Basis Data", "nilai"=>75],
    ["nama"=>"Citra", "nim"=>"21060125140310", "mk"=>"Jaringan Komputer", "nilai"=>62],
    ["nama"=>"Dewi", "nim"=>"21060125140420", "mk"=>"Algoritma", "nilai"=>55],
    ["nama"=>"Eko", "nim"=>"21060125140515", "mk"=>"Matematika Diskrit", "nilai"=>40],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Mahasiswa</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav>
        <a href="index.php">Daftar Mahasiswa</a> | 
        <a href="tambah.php">Tambah Mahasiswa</a>
    </nav>

    <h2>Daftar Mahasiswa & Nilai</h2>
    <table>
        <tr>
            <th>Nama</th>
            <th>NIM</th>
            <th>Mata Kuliah</th>
            <th>Nilai Angka</th>
            <th>Nilai Huruf</th>
        </tr>
        <?php foreach ($mahasiswa as $m): ?>
        <tr>
            <td><?= $m["nama"]; ?></td>
            <td><?= $m["nim"]; ?></td>
            <td><?= $m["mk"]; ?></td>
            <td><?= $m["nilai"]; ?></td>
            <td><?= konversiNilai($m["nilai"]); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
