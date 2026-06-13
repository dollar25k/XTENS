<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator PHP Lengkap</title>
</head>
<body>
    <h2>Kalkulator Lengkap</h2>
    <form method="post">
        <input type="number" name="angka1" placeholder="Angka 1" required>
        <input type="number" name="angka2" placeholder="Angka 2" id="angka2" required>
        <select name="operasi">
            <option value="+">Penambahan (+)</option>
            <option value="-">Pengurangan (-)</option>
            <option value="*">Perkalian (*)</option>
            <option value="/">Pembagian (/)</option>
            <option value="pow">Pangkat (^)</option>
            <option value="root">Akar Kuadrat</option>
            <option value="log">Logaritma</option>
            <option value="sin">Sinus (sin)</option>
            <option value="cos">Cosinus (cos)</option>
            <option value="tan">Tangen (tan)</option>
            <option value="factorial">Faktorial</option>
        </select>
        <button type="submit" name="hitung">Hitung</button>
    </form>

    <?php
    function faktorial($n) {
        if ($n <= 1) return 1;
        return $n * faktorial($n - 1);
    }

    if (isset($_POST['hitung'])) {
        $angka1 = $_POST['angka1'];
        $angka2 = $_POST['angka2'];
        $operasi = $_POST['operasi'];

        switch ($operasi) {
            case '+':
                $hasil = $angka1 + $angka2;
                break;
            case '-':
                $hasil = $angka1 - $angka2;
                break;
            case '*':
                $hasil = $angka1 * $angka2;
                break;
            case '/':
                $hasil = $angka2 != 0 ? $angka1 / $angka2 : "Error: Pembagian dengan 0";
                break;
            case 'pow':
                $hasil = pow($angka1, $angka2);
                break;
            case 'root':
                $hasil = $angka1 >= 0 ? sqrt($angka1) : "Error: Akar negatif";
                break;
            case 'log':
                $hasil = $angka1 > 0 ? log($angka1) / log($angka2) : "Error: Logaritma tidak valid";
                break;
            case 'sin':
                $hasil = sin($angka1);
                break;
            case 'cos':
                $hasil = cos($angka1);
                break;
            case 'tan':
                $hasil = tan($angka1);
                break;
            case 'factorial':
                $hasil = $angka1 >= 0 ? faktorial($angka1) : "Error: Faktorial negatif";
                break;
            default:
                $hasil = "Error: Operasi tidak valid";
        }

        echo "<p>Hasil: <strong>$hasil</strong></p>";
    }
    ?>
</body>
</html>
