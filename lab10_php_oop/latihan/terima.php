<?php
// Latihan 2.4 - Halaman penerima POST: menampilkan kembali data dengan escaping HTML
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }

$labels = [
    "nama" => "Nama Lengkap", "email" => "Email", "pass" => "Password",
    "tgl_lahir" => "Tanggal Lahir", "jenis_kelamin" => "Jenis Kelamin",
    "agama" => "Agama", "hobi" => "Hobi", "alamat" => "Alamat Lengkap"
];
$kirim = $_SERVER["REQUEST_METHOD"] === "POST";
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Data Diterima</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="polos">
<h2>Data yang Diterima</h2>
<?php if (!$kirim): ?>
    <p>Tidak ada data. Silakan isi <a href="form_input.php">form</a> terlebih dahulu.</p>
<?php else: ?>
    <table>
        <thead><tr><th>Field</th><th>Nilai</th></tr></thead>
        <tbody>
        <?php foreach ($labels as $k => $label): ?>
            <?php $v = $_POST[$k] ?? ""; ?>
            <tr>
                <td><?= e($label) ?></td>
                <td>
                <?php
                if ($k === "pass") {
                    // Password tidak ditampilkan; hanya panjangnya.
                    echo e(str_repeat("•", is_string($v) ? strlen($v) : 0)) . " (disembunyikan)";
                } elseif (is_array($v)) {
                    // Checkbox dapat mengirim beberapa nilai
                    echo $v ? e(implode(", ", $v)) : "<em>(tidak ada yang dipilih)</em>";
                } else {
                    echo $v === "" ? "<em>(kosong)</em>" : e($v);
                }
                ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
<p><a href="form_input.php">&laquo; Kembali ke form</a></p>
</body>
</html>
