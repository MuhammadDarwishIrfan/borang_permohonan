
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
                       class="form-control">

            </div>

            <!-- NO KAD PENGENALAN -->
            <div class="mb-3">

                <label class="form-label">
                    No. Kad Pengenalan <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="no_ic"
                       class="form-control">

            </div>

            <!-- NO TELEFON -->
            <div class="mb-3">

                <label class="form-label">
                    No. Telefon <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="telefon"
                       class="form-control">

            </div>

            <!-- EMAIL -->
            <div class="mb-3">

                <label class="form-label">
                    Email <span class="text-danger">*</span>
                </label>

                <input type="email"
                       name="email"
                       class="form-control">

            </div>

            <!-- TARIKH PERMOHONAN -->
            <div class="mb-3">

                <label class="form-label">
                    Tarikh Permohonan <span class="text-danger">*</span>
                </label>

                <input type="date"
                       name="tarikh"
                       class="form-control">

            </div>

            <!-- SEBAB PERMOHONAN -->
            <div class="mb-3">

                <label class="form-label">
                    Sebab Permohonan <span class="text-danger">*</span>
                </label>

                <textarea name="sebab"
                          class="form-control"
                          rows="3"></textarea>

            </div>

            <!-- SUBMIT BUTTON -->
            <button type="submit" class="btn btn-primary w-100">
                Submit
            </button>

        </form>

    </div>

</div>

</body>
</html>
