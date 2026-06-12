<?php
//  1. CAESAR CIPHER
function caesarEncode(string $text, int $shift): string
{
    $shift = (($shift % 26) + 26) % 26;
    $result = '';
    foreach (str_split($text) as $char) {
        if (ctype_alpha($char)) {
            $base = ctype_upper($char) ? ord('A') : ord('a');
            $result .= chr($base + (ord($char) - $base + $shift) % 26);
        } else {
            $result .= $char;
        }
    }
    return $result;
}

function caesarDecode(string $text, int $shift): string
{
    return caesarEncode($text, 26 - (($shift % 26) + 26) % 26);
}
//  2. VIGENERE CIPHER
function vigenereEncode(string $text, string $key): string
{
    $key = strtoupper(preg_replace('/[^a-zA-Z]/', '', $key));
    $keyLen = strlen($key);
    if ($keyLen === 0) return $text;

    $result = '';
    $keyIdx = 0;
    foreach (str_split($text) as $char) {
        if (ctype_alpha($char)) {
            $base = ctype_upper($char) ? ord('A') : ord('a');
            $shift = ord($key[$keyIdx % $keyLen]) - ord('A');
            $result .= chr($base + (ord($char) - $base + $shift) % 26);
            $keyIdx++;
        } else {
            $result .= $char;
        }
    }
    return $result;
}

function vigenereDecode(string $text, string $key): string
{
    $key = strtoupper(preg_replace('/[^a-zA-Z]/', '', $key));
    $keyLen = strlen($key);
    if ($keyLen === 0) return $text;

    $result = '';
    $keyIdx = 0;
    foreach (str_split($text) as $char) {
        if (ctype_alpha($char)) {
            $base = ctype_upper($char) ? ord('A') : ord('a');
            $shift = ord($key[$keyIdx % $keyLen]) - ord('A');
            $result .= chr($base + (ord($char) - $base - $shift + 26) % 26);
            $keyIdx++;
        } else {
            $result .= $char;
        }
    }
    return $result;
}
//  3. KOMBINASI CAESAR + VIGENERE
function combinedEncode(string $plaintext, int $caesarShift, string $vigenereKey): string
{
    $afterCaesar = caesarEncode($plaintext, $caesarShift);
    return vigenereEncode($afterCaesar, $vigenereKey);
}

function combinedDecode(string $ciphertext, int $caesarShift, string $vigenereKey): string
{
    $afterVigenere = vigenereDecode($ciphertext, $vigenereKey);
    return caesarDecode($afterVigenere, $caesarShift);
}
//  4. PROSES FORM
$result = '';
$inputText = '';
$shift = 3;
$key = 'KUNCI';
$mode = 'encode';
$cipherType = 'combined'; // caesar | vigenere | combined
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inputText  = $_POST['text'] ?? '';
    $shift      = (int)($_POST['shift'] ?? 3);
    $key        = $_POST['key'] ?? '';
    $mode       = $_POST['mode'] ?? 'encode';
    $cipherType = $_POST['cipher_type'] ?? 'combined';

    if (trim($inputText) === '') {
        $error = 'Teks tidak boleh kosong.';
    } elseif ($cipherType !== 'caesar' && trim($key) === '') {
        $error = 'Kata kunci Vigenere tidak boleh kosong.';
    } else {
        if ($mode === 'encode') {
            switch ($cipherType) {
                case 'caesar':
                    $result = caesarEncode($inputText, $shift);
                    break;
                case 'vigenere':
                    $result = vigenereEncode($inputText, $key);
                    break;
                default: // combined
                    $result = combinedEncode($inputText, $shift, $key);
                    break;
            }
        } else {
            switch ($cipherType) {
                case 'caesar':
                    $result = caesarDecode($inputText, $shift);
                    break;
                case 'vigenere':
                    $result = vigenereDecode($inputText, $key);
                    break;
                default: // combined
                    $result = combinedDecode($inputText, $shift, $key);
                    break;
            }
        }
    }
}

$cipherLabels = [
    'caesar'   => 'Caesar Cipher',
    'vigenere' => 'Vigenere Cipher',
    'combined' => 'Kombinasi Caesar + Vigenere',
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cipher Encoder/Decoder</title>
<link rel="stylesheet" href="style.css" />
</head>
<body>
<div class="container">

    <header>
        <div class="tag">CIPHER ENCODER</div>
        <h1>🔐 Cipher Tool</h1>
        <p>Pilih jenis cipher, lalu encode atau decode pesanmu</p>
    </header>

    <form method="POST" class="card">

        <!-- Pilihan jenis cipher -->
        <label>Jenis Cipher</label>
        <div class="cipher-toggle">
            <input type="radio" id="c-caesar" name="cipher_type" value="caesar" <?= $cipherType === 'caesar' ? 'checked' : '' ?> onclick="updateFields()">
            <label for="c-caesar">⚔️ Caesar</label>

            <input type="radio" id="c-vigenere" name="cipher_type" value="vigenere" <?= $cipherType === 'vigenere' ? 'checked' : '' ?> onclick="updateFields()">
            <label for="c-vigenere">🔑 Vigenere</label>

            <input type="radio" id="c-combined" name="cipher_type" value="combined" <?= $cipherType === 'combined' ? 'checked' : '' ?> onclick="updateFields()">
            <label for="c-combined">🛡️ Kombinasi</label>
        </div>

        <!-- Encode / Decode -->
        <div class="mode-toggle">
            <input type="radio" id="mode-encode" name="mode" value="encode" <?= $mode === 'encode' ? 'checked' : '' ?>>
            <label for="mode-encode">🔒 Encode</label>

            <input type="radio" id="mode-decode" name="mode" value="decode" <?= $mode === 'decode' ? 'checked' : '' ?>>
            <label for="mode-decode">🔓 Decode</label>
        </div>

        <label for="text">Teks Input</label>
        <textarea id="text" name="text" rows="3" placeholder="Ketik pesan di sini..."><?= htmlspecialchars($inputText) ?></textarea>

        <div class="row">
            <!-- Caesar shift: muncul untuk caesar & combined -->
            <div class="field-group" id="field-shift">
                <label for="shift">Caesar Shift (1-25)</label>
                <input type="number" id="shift" name="shift" min="1" max="25" value="<?= htmlspecialchars((string)$shift) ?>">
            </div>
            <!-- Vigenere key: muncul untuk vigenere & combined -->
            <div class="field-group" id="field-key">
                <label for="key">Vigenere Key</label>
                <input type="text" id="key" name="key" placeholder="contoh: KUNCI" value="<?= htmlspecialchars($key) ?>">
            </div>
        </div>

        <button type="submit">🚀 Proses</button>
    </form>

    <?php if ($error): ?>
        <div class="card">
            <label>⚠️ Error</label>
            <div class="error-box"><?= htmlspecialchars($error) ?></div>
        </div>
    <?php elseif ($result !== ''): ?>
        <div class="card">
            <div class="badge"><?= $cipherLabels[$cipherType] ?></div>
            <label><?= $mode === 'encode' ? 'Hasil Tersandi (Ciphertext)' : 'Hasil Asli (Plaintext)' ?></label>
            <div class="result-box"><?= htmlspecialchars($result) ?></div>
        </div>
    <?php endif; ?>

    <div class="card">
        <label>ℹ️ Cara Kerja</label>
        <div class="info">
            <b>Caesar Cipher: Menggeser setiap huruf sebanyak N posisi dalam alfabet.<br><br>
            <b>Vigenere Cipher: Menggeser setiap huruf berdasarkan kata kunci yang berulang.<br><br>
            <b>Kombinasi: Encode = Caesar lalu Vigenere. Decode = Vigenere lalu Caesar (urutan dibalik).<br><br>
            Karakter non-huruf (spasi, angka, tanda baca) tidak diubah.
        </div>
    </div>

    <footer>
        Analisis dan Desain Perangkat Lunak<br>
    </footer>

</div>

<script>
function updateFields() {
    const type = document.querySelector('input[name="cipher_type"]:checked').value;
    const shiftField = document.getElementById('field-shift');
    const keyField = document.getElementById('field-key');

    shiftField.classList.remove('active');
    keyField.classList.remove('active');

    if (type === 'caesar') {
        shiftField.classList.add('active');
    } else if (type === 'vigenere') {
        keyField.classList.add('active');
    } else { // combined
        shiftField.classList.add('active');
        keyField.classList.add('active');
    }
}
// Run on page load to set correct initial state
updateFields();
</script>

</body>
</html>