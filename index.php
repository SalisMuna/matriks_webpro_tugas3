<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Operasi Matriks B</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 30px;
        }
        h2 {
            text-align: center;
        }
        .matrix-container {
            display: flex;
            justify-content: center;
            gap: 40px;
            margin-bottom: 40px;
        }
        table {
            border-collapse: collapse;
            background-color: white;
        }
        td {
            border: 1px solid #000;
            padding: 12px 18px;
            text-align: center;
            font-size: 18px;
        }
        .label {
            text-align: center;
            font-weight: bold;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<?php
// Matriks B
$B = [
    [9, 8, 7],
    [6, 5, 4],
    [3, 2, 1]
];

// Hitung 2B
$twoB = [];
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        $twoB[$i][$j] = 2 * $B[$i][$j];
    }
}

// Hitung hasil akhir: 2B + B
$result = [];
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        $result[$i][$j] = $twoB[$i][$j] + $B[$i][$j];
    }
}
?>

<h2>Operasi Matriks</h2>

<div class="matrix-container">
    <!-- Matriks B -->
    <div>
        <div class="label">Matriks B</div>
        <table>
            <?php foreach ($B as $row): ?>
                <tr>
                    <?php foreach ($row as $value): ?>
                        <td><?= $value ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <!-- Matriks 2B -->
    <div>
        <div class="label">Matriks 2B</div>
        <table>
            <?php foreach ($twoB as $row): ?>
                <tr>
                    <?php foreach ($row as $value): ?>
                        <td><?= $value ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <!-- Hasil Akhir -->
    <div>
        <div class="label">Hasil (2B + B)</div>
        <table>
            <?php foreach ($result as $row): ?>
                <tr>
                    <?php foreach ($row as $value): ?>
                        <td><?= $value ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>

</body>
</html>
