<?php
// session_start();
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();

$view = $_GET['view'] ?? 'session';

if ($view == "session") {
    if (isset($_SESSION['permohonan'])) {
        $data = $_SESSION['permohonan'];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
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

<form method="POST">
    Nama Pemohon:
    <input type="text" name="nama">
    <br><br>

    No. Matrik:
    <input type="text" name="matrik">
    <br><br>

    No. Kad Pengenalan:
    <input type="text" name="ic">
    <br><br>

    Tarikh Cuti:
    <input type="date" name="tarikh">
    <br><br>

    Tujuan Cuti:
    <textarea name="tujuan"></textarea>
    <br><br>

    <button type="submit" name="submit">
        Submit
    </button>
</form>

</body>
</html>