
<?php
session_start();

$message = "";
$messageType = "info";
$action = $_GET['action'] ?? "";

$displayData = [];
$mysqlRows = [];

// Default form values
$formData = [
    'nama' => '',
    'ic' => '',
    'email' => '',
    'telefon' => '',
    'tujuan' => ''
];

// Paparkan semula input jika validation gagal
if (isset($_SESSION['old'])) {
    $formData = $_SESSION['old'];
    unset($_SESSION['old']);
}

// Paparkan error validation
$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['errors']);

// Mesej berjaya atau gagal
if (isset($_SESSION['success'])) {
    $message = $_SESSION['success'];
    $messageType = "success";
    unset($_SESSION['success']);
}

if (isset($_SESSION['error_message'])) {
    $message = $_SESSION['error_message'];
    $messageType = "danger";
    unset($_SESSION['error_message']);
}

// Sambungan database
function connectDatabase()
{
    $conn = new mysqli("localhost", "root", "", "db_permohonan");

    if ($conn->connect_error) {
        return false;
    }

    $conn->set_charset("utf8mb4");
    return $conn;
}

// BUTTON SESSION
if ($action === "session") {

    if (isset($_SESSION['borang'])) {
        $displayData = $_SESSION['borang'];

        $message = "Data berjaya diambil daripada Session.";
        $messageType = "success";
    } else {
        $message = "Tiada data dalam Session. Sila hantar borang dahulu.";
        $messageType = "warning";
    }
}

// BUTTON COOKIES
if ($action === "cookies") {

    if (isset($_COOKIE['borang_ringkas'])) {

        $cookieData = json_decode($_COOKIE['borang_ringkas'], true);

        if (is_array($cookieData)) {
            $displayData = $cookieData;

            $message = "Data berjaya diambil daripada Cookies.";
            $messageType = "success";
        } else {
            $message = "Data Cookies tidak sah.";
            $messageType = "danger";
        }

    } else {
        $message = "Tiada Cookies. Sila hantar borang dahulu.";
        $messageType = "warning";
    }
}

// BUTTON MYSQL
if ($action === "mysql") {

    $conn = connectDatabase();

    if ($conn === false) {

        $message = "Sambungan MySQL gagal. Pastikan MySQL aktif.";
        $messageType = "danger";

    } else {

        $sql = "SELECT * FROM permohonan ORDER BY id DESC";
        $result = $conn->query($sql);

        if ($result) {

            while ($row = $result->fetch_assoc()) {
                $mysqlRows[] = $row;
            }

            $message = "Data berjaya diambil daripada MySQL.";
            $messageType = "success";

            if (empty($mysqlRows)) {
                $message = "Tiada rekod dalam database.";
                $messageType = "warning";
            }

        } else {
            $message = "Ralat mendapatkan data: " . $conn->error;
            $messageType = "danger";
        }

        $conn->close();
    }
}

require 'borang.view.php';
?>
