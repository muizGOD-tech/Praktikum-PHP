<?php
include "koneksi.php";
$query  = "SELECT * FROM matakuliah ORDER BY semester ASC, kode_mk ASC";
$result = mysqli_query($koneksi, $query);

$qTotal = mysqli_query($koneksi, "SELECT SUM(sks) AS total_sks FROM matakuliah");
$total  = mysqli_fetch_assoc($qTotal)['total_sks'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mata Kuliah</title>
    <style>
        body  { font-family: Arial, sans-serif; margin: 30px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #888; padding: 8px; text-align: left; }
        th    { background: #d9e2f3; }
        .center { text-align: center; }
    </style>
</head>
<body>
    <h2>Daftar Mata Kuliah</h2>
    <table>
        <tr>
            <th class="center">No</th>
            <th>Kode MK</th>
            <th>Nama Mata Kuliah</th>
            <th class="center">SKS</th>
            <th class="center">Semester</th>
            <th>Jenis</th>
            <th>Dosen Pengampu</th>
        </tr>
        <?php
        $no = 1;
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td class='center'>" . $no++ . "</td>";
            echo "<td>" . htmlspecialchars($row['kode_mk']) . "</td>";
            echo "<td>" . htmlspecialchars($row['nama_mk']) . "</td>";
            echo "<td class='center'>" . $row['sks'] . "</td>";
            echo "<td class='center'>" . $row['semester'] . "</td>";
            echo "<td>" . htmlspecialchars($row['jenis']) . "</td>";
            echo "<td>" . htmlspecialchars($row['dosen_pengampu']) . "</td>";
            echo "</tr>";
        }
        ?>
    </table>

    <p><strong>Total SKS seluruh mata kuliah: <?php echo $total; ?></strong></p>
</body>
</html>
<?php mysqli_close($koneksi); ?>