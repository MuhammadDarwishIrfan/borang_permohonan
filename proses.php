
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

// AMBIL DATA DARIPADA BORANG
$data = [
    "nama" => trim($_POST["nama"] ?? ""),
    "no_ic" => trim($_POST["no_ic"] ?? ""),
    "telefon" => trim($_POST["telefon"] ?? ""),
    "email" => trim($_POST["email"] ?? ""),
    "tarikh" => trim($_POST["tarikh"] ?? ""),
    "sebab" => trim($_POST["sebab"] ?? "")
];

$source = $_POST["source"] ?? "mysql";

if (!in_array($source, ["session", "cookies", "mysql"])) {
    $source = "mysql";
}

// VALIDATION PHP
$errors = [];

// NAMA
if ($data["nama"] == "") {

    $errors["nama"] = "Sila isi nama penuh.";
}

// NO KAD PENGENALAN
if ($data["no_ic"] == "") {

    $errors["no_ic"] = "Sila isi nombor kad pengenalan.";

} elseif (!preg_match("/^[0-9]+$/", $data["no_ic"])) {

    $errors["no_ic"] = "Nombor kad pengenalan mestilah angka semata-mata.";

} elseif (strlen($data["no_ic"]) != 12) {

    $errors["no_ic"] = "Nombor kad pengenalan mestilah 12 digit.";
}

// NOMBOR TELEFON
if ($data["telefon"] == "") {

    $errors["telefon"] = "Sila isi nombor telefon.";

} elseif (!preg_match("/^[0-9]{10,11}$/", $data["telefon"])) {

    $errors["telefon"] = "Nombor telefon mestilah 10 hingga 11 digit.";
}

// EMAIL
if ($data["email"] == "") {

    $errors["email"] = "Sila isi alamat e-mel.";

} elseif (!filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {

    $errors["email"] = "E-mel anda tidak lengkap atau tidak sah.";
}

// TARIKH
$date = DateTime::createFromFormat("!Y-m-d", $data["tarikh"]);

if ($data["tarikh"] == "") {

    $errors["tarikh"] = "Sila pilih tarikh permohonan.";

} elseif (
    !$date ||
    $date->format("Y-m-d") != $data["tarikh"]
) {

    $errors["tarikh"] = "Sila pilih tarikh yang sah.";
}

// SEBAB
if ($data["sebab"] == "") {

    $errors["sebab"] = "Sila nyatakan sebab permohonan.";
}

// JIKA ADA ERROR
if (!empty($errors)) {

    $_SESSION["errors"] = $errors;
    $_SESSION["old_data"] = $data;

    $conn->close();

    header("Location: index.php?source=" . $source);
    exit();
}

// 1. SIMPAN DATA SESSION
$_SESSION["permohonan"] = $data;

// 2. SIMPAN DATA COOKIES (5 MINIT)
foreach ($data as $key => $value) {

    setcookie(
        $key,
        $value,
        time() + 300,
        "/"
    );
}

// 3. SIMPAN DATA MYSQL

// SEMAK REKOD SEDIA ADA
$result = $conn->query(
    "SELECT id FROM permohonan
     ORDER BY id ASC
     LIMIT 1"
);

if (!$result) {
    die("Database error: " . $conn->error);
}

if ($result->num_rows > 0) {

    // UPDATE REKOD
    $row = $result->fetch_assoc();

    $id = $row["id"];

    $stmt = $conn->prepare(
        "UPDATE permohonan
         SET nama = ?,
             no_ic = ?,
             telefon = ?,
             email = ?,
             tarikh = ?,
             sebab = ?
         WHERE id = ?"
    );

    $stmt->bind_param(
        "ssssssi",
        $data["nama"],
        $data["no_ic"],
        $data["telefon"],
        $data["email"],
        $data["tarikh"],
        $data["sebab"],
        $id
    );

} else {

    // INSERT REKOD PERTAMA
    $stmt = $conn->prepare(
        "INSERT INTO permohonan
        (nama, no_ic, telefon, email, tarikh, sebab)
        VALUES (?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "ssssss",
        $data["nama"],
        $data["no_ic"],
        $data["telefon"],
        $data["email"],
        $data["tarikh"],
        $data["sebab"]
    );
}

// JALANKAN QUERY
if (!$stmt->execute()) {

    die("Database error: " . $stmt->error);
}

// TUTUP CONNECTION
$stmt->close();
$conn->close();

// KEMBALI KE INDEX.PHP
header("Location: index.php?source=" . $source);
exit();
?>
