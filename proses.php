
<?php
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Gunakan form untuk mengirim data.");
}

$nama  = $_POST["nama"] ?? "";
$email = $_POST["email"] ?? "";
$pesan = $_POST["pesan"] ?? "";

$errors = [];

if (!is_string($nama) || !is_string($email) || !is_string($pesan)) {
    http_response_code(400);
    exit("Format data tidak valid.");
}

$nama  = trim($nama);
$email = trim($email);
$pesan = trim($pesan);

if ($nama === "") {
    $errors[] = "Nama wajib diisi.";
} elseif (strlen($nama) > 80) {
    $errors[] = "Nama maksimal 80 karakter.";
    
}

if ($email === "") {
    $errors[] = "Email wajib diisi.";
} elseif (strlen($email) > 120 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Format email tidak valid.";
}

if ($pesan === "") {
    $errors[] = "Pesan wajib diisi.";
} elseif (strlen($pesan) > 500) {
    $errors[] = "Pesan maksimal 500 karakter.";
}

if (empty($errors)) {

    $query = mysqli_prepare(
        $conn,
        "INSERT INTO tamu (nama, email, pesan) VALUES (?, ?, ?)"
    );

    if ($query) {
        mysqli_stmt_bind_param($query, "sss", $nama, $email, $pesan);

        if (mysqli_stmt_execute($query)) {
            $status = true;
        } else {
            $status = false;
            $errors[] = "Data gagal disimpan ke database.";
        }

        mysqli_stmt_close($query);

    } else {
        $status = false;
        $errors[] = "Query database gagal diproses.";
    }

} else {
    $status = false;
}

$nama_tampil  = htmlspecialchars($nama, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
$email_tampil = htmlspecialchars($email, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
$pesan_tampil = htmlspecialchars($pesan, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");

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

    <?php if ($status): ?>

        <h1>Data berhasil diterima!</h1>
        <p>Data buku tamu berhasil diproses dan disimpan ke database.</p>

        <h2>Detail Data</h2>

        <p>Nama: <?= $nama_tampil ?></p>
        <p>Email: <?= $email_tampil ?></p>

        <h2>Pesan</h2>
        <p class="pesan"><?= $pesan_tampil ?></p>

        <p>Data berhasil disimpan secara permanen ke database.</p>

    <?php else: ?>

        <h1>Data tidak berhasil diproses</h1>

        <p>Periksa kembali data yang kamu masukkan:</p>

        <ul>
            <?php foreach ($errors as $error): ?>
                <li>
                    <?= htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?>
                </li>
            <?php endforeach; ?>
        </ul>

    <?php endif; ?>

    <a href="tambah_data.php">Kembali ke form</a>

</main>
</body>
</html>
