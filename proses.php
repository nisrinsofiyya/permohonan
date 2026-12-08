<?php

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();
// Connect to MySQL
$conn = new mysqli("localhost", "root", "");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->query("CREATE DATABASE IF NOT EXISTS permohonan_db");
$conn->select_db("permohonan_db");

// CREATE TABLE
$conn->query("CREATE TABLE IF NOT EXISTS permohonan (
    id INT PRIMARY KEY,
    nama VARCHAR(100),
    no_kp VARCHAR(12),
    matrik VARCHAR(30),
    tarikh DATE,
    masa VARCHAR(10),
    tujuan TEXT,
)");

// UPDATE OLD TABLE STRUCTURE IF NEEDED
$check = $conn->query("SHOW COLUMNS FROM permohonan LIKE 'no_kp'");
if ($check->num_rows == 0) {
    $conn->query("ALTER TABLE permohonan ADD no_kp VARCHAR(12)");
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = $_POST['nama'] ?? '';
    $no_kp = $_POST['no_kp'] ?? '';
    $matrik = $_POST['matrik'] ?? '';
    $tarikh = $_POST['tarikh'] ?? '';
    $tujuan = $_POST['tujuan'] ?? '';

    $data =[
        'nama' => $nama,
        'no_kp' => $no_kp,
        'matrik' => $matrik,
        'tarikh' => $tarikh,
        'tujuan' => $tujuan
    ];

    $_SESSION['form_data'] = $data;

    echo "Form submitted successfully!";
    
    //validation 
    
    $errors = [];

     if ($data['nama'] == '') {
        $errors['nama'] = "Sila isi nama penuh.";
    }

    if ($data['no_kp'] == '') {
        $errors['no_kp'] = "Sila isi nombor kad pengenalan.";
    } elseif (!preg_match('/^[0-9]{12}$/', $data['no_kp'])) {
        $errors['no_kp'] = "Nombor kad pengenalan mestilah 12 digit angka sahaja.";
    }
    if ($data['matrik'] == '') {
        $errors['matrik'] = "Sila isi nombor matrik.";
    }

     $date = DateTime::createFromFormat('!Y-m-d', $data['tarikh']);

    if (!$date || $date->format('Y-m-d') != $data['tarikh']) {
        $errors['tarikh'] = "Sila pilih tarikh penggunaan.";
    }
    if ($data['tujuan'] == '') {
        $errors['tujuan'] = "Sila isi tujuan cuti.";
    }

     // kalau validation fail 
    if (!empty($errors)) {

        $_SESSION['form_errors'] = $errors;
        $_SESSION['old_input'] = $data;

        header("Location: index.php");
        exit();

        // simpan data ke session
         $_SESSION['permohonan'] = $data;

         
        foreach ($data as $key => $value) {

        setcookie(
             'matrik_' . $key,
        (string)$value,
        time() + 120,
        '/'
    );

}

// mysql record
$check = $conn->query(
    "SELECT id FROM permohonan WHERE id = 1"
);

// UPDATE IF RECORD EXISTS
if ($check->num_rows > 0) {

    $stmt = $conn->prepare(
        "UPDATE permohonan SET
        nama = ?,
        no_kp = ?,
        matrik = ?,
        tarikh = ?,
        masa = ?,
        tujuan = ?,
        WHERE id = 1"
    );

    $stmt->bind_param(
        "sssssssssi",
        $data['nama'],
        $data['no_kp'],
        $data['matrik'],
        $data['tarikh'],
        $data['masa'],
        $data['tujuan'],
    );

} else {

    // INSERT IF NO RECORD EXISTS
    $stmt = $conn->prepare(
        "INSERT INTO permohonan
        (id, nama, no_kp, matrik,tarikh, masa, tujuan)
        VALUES (1, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "sssssssssi",
        $data['nama'],
        $data['no_kp'],
        $data['matrik'],
        $data['program'],
        $data['tarikh'],
        $data['masa'],
        $data['tujuan'],
    );

}

// EXECUTE QUERY
if ($stmt->execute()) {

    header("Location: index.php?status=success");
    exit();

} else {

    die("Database error: " . $stmt->error);

}

    } else {

        echo "Validation successful!";

    }

} else {
    echo "Please submit the form first.";
}

