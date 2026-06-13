<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator PHP</title>
</head>
<body>
    <h2>Kalkulator Sederhana</h2>
    <form method="post">
        <input type="number" name="angka1" placeholder="Angka 1" required>
        <select name="operasi">
            <option value="+">+</option>
            <option value="-">-</option>
            <option value="*">*</option>
            <option value="/">/</option>
        </select>
        <input type="number" name="angka2" placeholder="Angka 2" required>
        <button type="submit" name="hitung">Hitung</button>
    </form>

    <?php
    if (isset($_POST['hitung'])) {
        $angka1 = $_POST['angka1'];
        $angka2 = $_POST['angka2'];
        $operasi = $_POST['operasi'];

        if ($operasi == '+') {
            $hasil = $angka1 + $angka2;
        } elseif ($operasi == '-') {
            $hasil = $angka1 - $angka2;
        } elseif ($operasi == '*') {
            $hasil = $angka1 * $angka2;
        } elseif ($operasi == '/') {
            $hasil = $angka2 != 0 ? $angka1 / $angka2 : "Error: Pembagian dengan 0";
        }

        echo "<p>Hasil: <strong>$hasil</strong></p>";
    }
    ?>
</body>
</html>
