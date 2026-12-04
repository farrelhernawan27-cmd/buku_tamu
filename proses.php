<?php
// Header dan status harus ditetapkan sebelum HTML dikeluarkan.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Allow: POST");
    http_response_code(405);
    exit("Gunakan form untuk mengirim data.");
}

$nama = $_POST["nama"] ?? "";
$email = $_POST["email"] ?? "";
$pesan = $_POST["pesan"] ?? "";

// Kiriman nama[] menghasilkan array, sehingga ditolak sebelum trim().
if (!is_string($nama) || !is_string($email) || !is_string($pesan)) {
    http_response_code(400);
    exit("Semua isian harus berupa teks.");
}

$nama = trim($nama);
$email = trim($email);
$pesan = trim($pesan);

// Minggu 12 memerlukan ekstensi mbstring; jangan menggantinya dengan strlen().
if (!function_exists("mb_strlen")) {
    http_response_code(500);
    exit("Ekstensi mbstring belum aktif. Aktifkan mbstring pada php.ini lalu mulai ulang Apache.");
}

$errors = [];
if ($nama === "" || mb_strlen($nama, "UTF-8") > 80) {
    $errors[] = "Nama wajib diisi, maksimal 80 karakter.";
}
if (mb_strlen($email, "UTF-8") > 120 ||
    filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    $errors[] = "Email belum valid atau terlalu panjang.";
}
if ($pesan === "" || mb_strlen($pesan, "UTF-8") > 500) {
    $errors[] = "Pesan wajib diisi, maksimal 500 karakter.";
}
if ($errors) {
    http_response_code(422);
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Respons Buku Tamu</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
  <?php if ($errors): ?>
    <h1>Periksa kembali isian</h1>
    <ul>
      <?php foreach ($errors as $error): ?>
        <li><?= htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></li>
      <?php endforeach; ?>
    </ul>
  <?php else: ?>
  <h1>Data berhasil diterima</h1>
  <p>Nama: <?= htmlspecialchars($nama, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></p>
  <p>Email: <?= htmlspecialchars($email, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></p>
  <h2>Pesan</h2>
  <p class="pesan"><?= htmlspecialchars($pesan, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></p>
  <p>Data hanya ditampilkan, tidak disimpan permanen.</p>
  <?php endif; ?>
  <a href="index.php">Kembali ke form</a>
</main>
</body>
</html>
