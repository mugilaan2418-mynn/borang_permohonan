
<?php
session_start();

// Pastikan borang dihantar menggunakan POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

// Ambil data daripada borang
$nama = trim($_POST['nama'] ?? '');
$ic = trim($_POST['ic'] ?? '');
$email = trim($_POST['email'] ?? '');
$telefon = trim($_POST['telefon'] ?? '');
$tujuan = trim($_POST['tujuan'] ?? '');

// Validation
$errors = [];

if (empty($nama)) {
    $errors['nama'] = "Sila isi nama penuh.";
}

if (empty($ic)) {
    $errors['ic'] = "Sila isi nombor kad pengenalan.";
} elseif (!ctype_digit($ic)) {
    $errors['ic'] = "IC mestilah angka sahaja.";
} elseif (strlen($ic) != 12) {
    $errors['ic'] = "IC mestilah 12 digit.";
}

if (empty($email)) {
    $errors['email'] = "Sila isi alamat e-mel.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = "Alamat e-mel tidak sah.";
}

if (empty($telefon)) {
    $errors['telefon'] = "Sila isi nombor telefon.";
}

if (empty($tujuan)) {
    $errors['tujuan'] = "Sila nyatakan tujuan permohonan.";
}

// Jika validation gagal
if (!empty($errors)) {
    $_SESSION['errors'] = $errors;

    $_SESSION['old'] = [
        'nama' => $nama,
        'ic' => $ic,
        'email' => $email,
        'telefon' => $telefon,
        'tujuan' => $tujuan
    ];

    header("Location: index.php");
    exit();
}

// Simpan semua maklumat dalam Session
$data = [
    'nama' => $nama,
    'ic' => $ic,
    'email' => $email,
    'telefon' => $telefon,
    'tujuan' => $tujuan
];

$_SESSION['borang'] = $data;

// Simpan Nama dan IC sahaja dalam Cookie selama 1 hari
$cookieData = [
    'nama' => $nama,
    'ic' => $ic
];

setcookie(
    'borang_ringkas',
    json_encode($cookieData),
    time() + 86400,
    '/'
);

// Sambungan MySQL
$conn = new mysqli("localhost", "root", "", "db_permohonan");

if ($conn->connect_error) {
    $_SESSION['error_message'] = "Sambungan MySQL gagal: " . $conn->connect_error;
    header("Location: index.php");
    exit();
}

$conn->set_charset("utf8mb4");

// Masukkan maklumat ke dalam database
$sql = "INSERT INTO permohonan (nama, no_ic, email, telefon, tujuan)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    $_SESSION['error_message'] = "Ralat SQL: " . $conn->error;
    $conn->close();
    header("Location: index.php");
    exit();
}

$stmt->bind_param("sssss", $nama, $ic, $email, $telefon, $tujuan);

if ($stmt->execute()) {
    $_SESSION['success'] = "Permohonan berjaya dihantar!";
} else {
    $_SESSION['error_message'] = "Gagal menyimpan data: " . $stmt->error;
}

$stmt->close();
$conn->close();

// Buang error dan old input lama
unset($_SESSION['errors']);
unset($_SESSION['old']);

// Kembali ke halaman utama
header("Location: index.php?action=session");
exit();
?>
