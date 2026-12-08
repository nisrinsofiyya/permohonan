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

    } else {

        echo "Validation successful!";

    }

} else {
    echo "Please submit the form first.";
}

