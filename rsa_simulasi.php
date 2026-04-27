<?php
function modPow($base, $exp, $mod) {
    $result = 1;
    for ($i = 0; $i < $exp; $i++) {
        $result = ($result * $base) % $mod;
    }
    return $result;
}

function modInverse($e, $phi) {
    for ($d = 1; $d < $phi; $d++) {
        if (($d * $e) % $phi == 1) {
            return $d;
        }
    }
    return null;
}

$p = 61;
$q = 53;
$n = $p * $q;
$phi = ($p - 1) * ($q - 1);
$e = 17;
$d = modInverse($e, $phi);

$hasil = "";
$pesanInput = "";
$aksi = "encrypt";

if (isset($_POST['proses'])) {
    $pesanInput = $_POST['pesan'];
    $aksi = $_POST['aksi'];

    if ($aksi == "encrypt") {
        $cipher = [];
        for ($i = 0; $i < strlen($pesanInput); $i++) {
            $m = ord($pesanInput[$i]);
            $cipher[] = modPow($m, $e, $n);
        }
        $hasil = implode(" ", $cipher);
    } else {
        $pecah = explode(" ", trim($pesanInput));
        $plain = "";

        foreach ($pecah as $c) {
            if ($c !== "") {
                $m = modPow((int)$c, $d, $n);
                $plain .= chr($m);
            }
        }

        $hasil = $plain;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Simulasi RSA</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: #eaf2ff;
        }

        .container {
            width: 90%;
            max-width: 780px;
            margin: 40px auto;
            background: white;
            border-radius: 14px;
            padding: 30px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        h1 {
            margin-top: 0;
            text-align: center;
            color: #1e3a8a;
            font-size: 30px;
        }

        .subtitle {
            text-align: center;
            color: #475569;
            margin-bottom: 25px;
        }

        .key-wrapper {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
        }

        .key-box {
            flex: 1;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 10px;
            padding: 15px;
            text-align: center;
            color: #1d4ed8;
            font-weight: bold;
        }

        .form-box {
            background: #f8fafc;
            border-left: 6px solid #2563eb;
            border-radius: 10px;
            padding: 22px;
            margin-bottom: 25px;
        }

        label {
            font-weight: bold;
            color: #1e293b;
            display: block;
            margin-bottom: 8px;
        }

        textarea {
            width: 100%;
            height: 110px;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #94a3b8;
            font-size: 15px;
            resize: none;
            margin-bottom: 18px;
        }

        select {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #94a3b8;
            font-size: 15px;
            margin-bottom: 18px;
            background: white;
        }

        button {
            width: 100%;
            padding: 14px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 17px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        h2 {
            color: #0f172a;
        }

        .hasil {
            min-height: 70px;
            background: #ecfdf5;
            border-left: 6px solid #16a34a;
            border-radius: 10px;
            padding: 18px;
            font-size: 18px;
            color: #14532d;
            font-weight: bold;
            word-wrap: break-word;
        }

        .catatan {
            margin-top: 20px;
            background: #fff7ed;
            border-left: 6px solid #f97316;
            border-radius: 10px;
            padding: 15px;
            color: #7c2d12;
            font-size: 14px;
        }

        .footer {
            text-align: center;
            margin-top: 25px;
            color: #64748b;
            font-size: 13px;
        }

        @media (max-width: 600px) {
            .key-wrapper {
                flex-direction: column;
            }

            .container {
                margin: 20px auto;
                padding: 20px;
            }

            h1 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

<div class="container">
    <h1>Aplikasi Enkripsi & Dekripsi RSA</h1>
    <p class="subtitle">Simulasi pengiriman pesan dari Bob ke Alice menggunakan algoritma RSA</p>

    <div class="key-wrapper">
        <div class="key-box">
            Public Key Alice<br>
            e = <?php echo $e; ?>, n = <?php echo $n; ?>
        </div>

        <div class="key-box">
            Private Key Alice<br>
            d = <?php echo $d; ?>, n = <?php echo $n; ?>
        </div>
    </div>

    <div class="form-box">
        <form method="post">
            <label>Masukkan Pesan / Ciphertext:</label>
            <textarea name="pesan" placeholder="Contoh: BOB atau 524 1307 524"><?php echo htmlspecialchars($pesanInput); ?></textarea>

            <label>Pilih Aksi:</label>
            <select name="aksi">
                <option value="encrypt" <?php if ($aksi == "encrypt") echo "selected"; ?>>
                    Enkripsi Plaintext ke Ciphertext
                </option>
                <option value="decrypt" <?php if ($aksi == "decrypt") echo "selected"; ?>>
                    Dekripsi Ciphertext ke Plaintext
                </option>
            </select>

            <button type="submit" name="proses">Proses RSA</button>
        </form>
    </div>

    <h2>Hasil Proses:</h2>
    <div class="hasil">
        <?php
        if ($hasil != "") {
            echo htmlspecialchars($hasil);
        } else {
            echo "Hasil akan muncul di sini.";
        }
        ?>
    </div>

    <div class="catatan">
        <b>Catatan:</b> Untuk enkripsi, masukkan teks biasa seperti <b>BOB</b>. 
        Untuk dekripsi, masukkan ciphertext berupa angka seperti <b>524 1307 524</b>.
    </div>

    <div class="footer">
        Bob mengenkripsi pesan menggunakan Public Key Alice, lalu Alice mendekripsi menggunakan Private Key Alice.
    </div>
</div>

</body>
</html>