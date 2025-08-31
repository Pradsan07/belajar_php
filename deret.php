<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dua Deret Angka</title>
</head>
<body>
    <h2>Membuat deret angka dimulai dari 4, dengan pola kelipatan 3 lalu dikurang 1 sampai 10 angka</h2>
    <table>
        <tr>
            <?php
            $jumlah = 10;
            $angka = 4;

            for ($i = 1; $i <= $jumlah; $i++) {
                echo "<td>$angka</td>";
                if ($i % 2 == 1) {
                    $angka = $angka * 3; // kali 3
                } else {
                    $angka = $angka - 1; // kurang 1
                }
            }
            ?>
        </tr>
    </table>

    <h2>Membuat deret angka dimulai dari 1, dengan pola kelipatan 5 lalu dikurang 1 sampai 10 angka</h2>
    <table>
        <tr>
            <?php
            $jumlah = 10;
            $angka = 1;

            for ($i = 1; $i <= $jumlah; $i++) {
                echo "<td>$angka</td>";
                if ($i % 2 == 1) {
                    $angka = $angka * 5; // kali 5
                } else {
                    $angka = $angka - 1; // kurang 1
                }
            }
            ?>
        </tr>
    </table>
</body>
</html>