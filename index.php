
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

// FUNGSI PAPAR ERROR
function displayError($errors, $field) {

    if (isset($errors[$field])) {

        echo '<div class="text-danger small mt-1">'
            . htmlspecialchars($errors[$field])
            . '</div>';
    }
}

// TUTUP DATABASE
$conn->close();
?>

<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Borang Permohonan Cuti Sakit</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5 mb-5">

    <div class="card shadow p-4">

        <!-- SESSION, COOKIES & MYSQL BUTTONS -->
        <div class="d-flex justify-content-end gap-2 mb-4">

            <a href="index.php?source=session"
               class="btn btn-primary">
                Session
            </a>

            <a href="index.php?source=cookies"
               class="btn btn-primary">
                Cookies
            </a>

            <a href="index.php?source=mysql"
               class="btn btn-primary">
                MySQL
            </a>

        </div>

        <!-- TAJUK BORANG -->
        <h2 class="text-center mb-4">
            Borang Permohonan Cuti Sakit
        </h2>

        <!-- BORANG PERMOHONAN -->
        <form action="proses.php" method="POST">

            <div class="mb-3">

                <label class="form-label">Nama Penuh</label>

                <input type="text"
                       name="nama"
                       class="form-control"
                       value="<?= htmlspecialchars($data['nama']) ?>">

                <?php displayError($errors, 'nama'); ?>

            </div>

            <div class="mb-3">

                <label class="form-label">No. Kad Pengenalan</label>

                <input type="text"
                       name="no_ic"
                       class="form-control"
                       value="<?= htmlspecialchars($data['no_ic']) ?>">

                <?php displayError($errors, 'no_ic'); ?>

            </div>

            <div class="mb-3">

                <label class="form-label">No. Telefon</label>

                <input type="text"
                       name="telefon"
                       class="form-control"
                       value="<?= htmlspecialchars($data['telefon']) ?>">

                <?php displayError($errors, 'telefon'); ?>

            </div>

            <div class="mb-3">

                <label class="form-label">Email</label>

                <input type="email"
                       name="email"
                       class="form-control"
                       value="<?= htmlspecialchars($data['email']) ?>">

                <?php displayError($errors, 'email'); ?>

            </div>

            <div class="mb-3">

                <label class="form-label">Tarikh Permohonan</label>

                <input type="date"
                       name="tarikh"
                       class="form-control"
                       value="<?= htmlspecialchars($data['tarikh']) ?>">

                <?php displayError($errors, 'tarikh'); ?>

            </div>

            <div class="mb-3">

                <label class="form-label">Sebab Permohonan</label>

                <textarea name="sebab"
                          class="form-control"
                          rows="3"><?= htmlspecialchars($data['sebab']) ?></textarea>

                <?php displayError($errors, 'sebab'); ?>

            </div>

            <input type="hidden"
                   name="source"
                   value="<?= htmlspecialchars($source) ?>">

            <!-- SUBMIT BUTTON -->
            <button type="submit" class="btn btn-primary w-100">
                Submit
            </button>

        </form>

    </div>

</div>

</body>
</html>
