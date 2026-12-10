
<?php
session_start();

// DATABASE CONNECTION
$conn = new mysqli(
    "localhost",
    "root",
    "",
    "borang_permohonan"
);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// DEFAULT DATA
$data = [
    "nama" => "",
    "no_ic" => "",
    "telefon" => "",
    "email" => "",
    "tarikh" => "",
    "sebab" => ""
];

$errors = [];

// PILIH SUMBER DATA
$source = $_GET["source"] ?? "mysql";

if (!in_array($source, ["session", "cookies", "mysql"])) {
    $source = "mysql";
}

// 1. AMBIL DATA SESSION
if ($source == "session") {

    if (isset($_SESSION["permohonan"])) {
        $data = array_merge(
            $data,
            $_SESSION["permohonan"]
        );
    }

// 2. AMBIL DATA COOKIES
} elseif ($source == "cookies") {

    foreach ($data as $key => $value) {

        if (isset($_COOKIE[$key])) {
            $data[$key] = $_COOKIE[$key];
        }
    }

// 3. AMBIL DATA MYSQL
} else {

    $result = $conn->query(
        "SELECT nama, no_ic, telefon, email, tarikh, sebab
         FROM permohonan
         ORDER BY id ASC
         LIMIT 1"
    );

    if ($result && $result->num_rows > 0) {

        $data = array_merge(
            $data,
            $result->fetch_assoc()
        );
    }
}

// PAPAR ERROR VALIDATION
if (isset($_SESSION["errors"])) {

    $errors = $_SESSION["errors"];

    $data = array_merge(
        $data,
        $_SESSION["old_data"] ?? []
    );

    unset($_SESSION["errors"]);
    unset($_SESSION["old_data"]);
}

// TUTUP DATABASE
$conn->close();

// PAPARKAN INTERFACE
require 'borang.view.php';
