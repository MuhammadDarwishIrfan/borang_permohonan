
<?php
// FUNGSI PAPAR ERROR
function displayError($errors, $field) {

    if (isset($errors[$field])) {

        echo '<div class="text-danger small mt-1">'
            . htmlspecialchars($errors[$field])
            . '</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Borang Permohonan Cuti Sakit</title>

    <!-- BOOTSTRAP CSS -->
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

            <!-- NAMA PENUH -->
            <div class="mb-3">

                <label class="form-label">
                    Nama Penuh <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="nama"
                       class="form-control"
                       value="<?= htmlspecialchars($data['nama']) ?>">

                <?php displayError($errors, 'nama'); ?>

            </div>

            <!-- NO KAD PENGENALAN -->
            <div class="mb-3">

                <label class="form-label">
                    No. Kad Pengenalan <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="no_ic"
                       class="form-control"
                       value="<?= htmlspecialchars($data['no_ic']) ?>">

                <?php displayError($errors, 'no_ic'); ?>

            </div>

            <!-- NO TELEFON -->
            <div class="mb-3">

                <label class="form-label">
                    No. Telefon <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="telefon"
                       class="form-control"
                       value="<?= htmlspecialchars($data['telefon']) ?>">

                <?php displayError($errors, 'telefon'); ?>

            </div>

            <!-- EMAIL -->
            <div class="mb-3">

                <label class="form-label">
                    Email <span class="text-danger">*</span>
                </label>

                <input type="email"
                       name="email"
                       class="form-control"
                       value="<?= htmlspecialchars($data['email']) ?>">

                <?php displayError($errors, 'email'); ?>

            </div>

            <!-- TARIKH PERMOHONAN -->
            <div class="mb-3">

                <label class="form-label">
                    Tarikh Permohonan <span class="text-danger">*</span>
                </label>

                <input type="date"
                       name="tarikh"
                       class="form-control"
                       value="<?= htmlspecialchars($data['tarikh']) ?>">

                <?php displayError($errors, 'tarikh'); ?>

            </div>

            <!-- SEBAB PERMOHONAN -->
            <div class="mb-3">

                <label class="form-label">
                    Sebab Permohonan <span class="text-danger">*</span>
                </label>

                <textarea name="sebab"
                          class="form-control"
                          rows="3"><?= htmlspecialchars($data['sebab']) ?></textarea>

                <?php displayError($errors, 'sebab'); ?>

            </div>

            <!-- SUMBER DATA -->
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
