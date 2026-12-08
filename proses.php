<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = $_POST['nama'] ?? '';
    $no_kp = $_POST['no_kp'] ?? '';
    $matrik = $_POST['matrik'] ?? '';
    $makmal = $_POST['makmal'] ?? '';
    $tarikh = $_POST['tarikh'] ?? '';
    $tujuan = $_POST['tujuan'] ?? '';

    echo "Form submitted successfully!";

} else {
    echo "Please submit the form first.";
}

?>
