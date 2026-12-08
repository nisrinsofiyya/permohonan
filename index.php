<?php
// session_start();
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();
$conn = new mysqli("localhost", "root", "");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Add new columns if using the previous table
$check = $conn->query("SHOW COLUMNS FROM permohonan LIKE 'no_kp'");
if ($check->num_rows == 0) {
    $conn->query("ALTER TABLE permohonan ADD no_kp VARCHAR(12)");
}

// DEFAULT DATA
$data = [
    "nama" => "",
    "no_kp" => "",
    "matrik" => "",
    "tarikh" => "",
    "masa" => "",
    "tujuan" => "",
];
$view = $_GET['view'] ?? 'session';

// mysql data
elseif ($view == "mysql") {
    $result = $conn->query(
        "SELECT * FROM permohonan WHERE id = 1"
    );

    if ($result && $row = $result->fetch_assoc()) {
        foreach ($data as $key => $value) {
            $data[$key] = $row[$key] ?? "";
        }
    }
}


// error and old input data
$errors = $_SESSION['form_errors'] ?? [];
$old = $_SESSION['old_input'] ?? [];

unset($_SESSION['form_errors']);
unset($_SESSION['old_input']);

if (!empty($old)) {
    $data = array_merge($data, $old);
}

// DISPLAY FUNCTION
function e($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}


if ($view == "session") {
    if (isset($_SESSION['permohonan'])) {
        $data = $_SESSION['permohonan'];
    }
}

// COOKIES DATA
elseif ($view == "cookies") {
    foreach ($data as $key => $value) {
        $data[$key] = $COOKIE['matrik' . $key] ?? "";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Permohonan Cuti </title>
    <!-- BOOTSTRAP 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
    rel="stylesheet">
</head>
<body>

<div class="container mt-4 mb-5">

    <!-- THREE BUTTONS -->
    <div class="d-flex justify-content-end gap-2 mb-4">

        <a href="?view=session" class="btn btn-primary">
            Session
        </a>

        <a href="?view=cookies" class="btn btn-success">
            Cookies
        </a>

        <a href="?view=mysql" class="btn btn-dark">
            MySQL
        </a>

</div>

<h2>BORANG PERMOHONAN CUTI </h2>
    <?php if (isset($_GET['status']) &&
              $_GET['status'] == 'success') { ?>

        <div class="alert alert-success">
            Permohonan berjaya disimpan.
        </div>

    <?php } ?>

    <!-- APPLICATION FORM -->
    <form action="proses.php" method="POST">

        <!-- FULL NAME -->
        <div class="mb-3">

            <label class="form-label">
                Nama Penuh <span class="text-danger">*</span>
            </label>

            <input type="text"
            name="nama"
            class="form-control"
            value="<?= e($data['nama']) ?>">

            <?php if (isset($errors['nama'])) { ?>
                <div class="text-danger">
                    <?= e($errors['nama']) ?>
                </div>
            <?php } ?>

        </div>

        <!-- IC NUMBER -->
        <div class="mb-3">

            <label class="form-label">
                No. Kad Pengenalan
                <span class="text-danger">*</span>
            </label>

            <input type="text"
            name="no_kp"
            class="form-control"
            value="<?= e($data['no_kp']) ?>">

            <?php if (isset($errors['no_kp'])) { ?>
                <div class="text-danger">
                    <?= e($errors['no_kp']) ?>
                </div>
            <?php } ?>

        </div>



        <!-- MATRIC NUMBER -->
        <div class="mb-3">

            <label class="form-label">
                No. Matrik <span class="text-danger">*</span>
            </label>

            <input type="text"
            name="matrik"
            class="form-control"
            value="<?= e($data['matrik']) ?>">

              <?php if (isset($errors['matrik'])) { ?>
                <div class="text-danger">
                    <?= e($errors['matrik']) ?>
                </div>
            <?php } ?>

        </div>
<!-- TIME -->
        <div class="mb-3">

            <label class="form-label">
                Masa Penggunaan
                <span class="text-danger">*</span>
            </label>

            <input type="time"
            name="masa"
            class="form-control"
            value="<?= e($data['masa']) ?>">

            <?php if (isset($errors['masa'])) { ?>
                <div class="text-danger">
                    <?= e($errors['masa']) ?>
                </div>
            <?php } ?>

</div>

         <!-- PURPOSE -->
        <div class="mb-3">

            <label class="form-label">
                Tujuan Cuti
                <span class="text-danger">*</span>
            </label>

            <textarea name="tujuan"
            class="form-control"
            rows="3"><?= e($data['tujuan']) ?></textarea>

            <?php if (isset($errors['tujuan'])) { ?>
                <div class="text-danger">
                    <?= e($errors['tujuan']) ?>
                </div>
            <?php } ?>

        </div>
  <!-- SUBMIT BUTTON -->
        <div class="d-grid">

            <button type="submit" class="btn btn-primary">
                Submit
            </button>

        </div>

    </form>

</div>
</html>