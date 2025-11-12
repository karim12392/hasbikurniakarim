<?php
// Proses dummy reset password
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    // Di aplikasi nyata, di sini akan mengirim email reset password
    echo '<script>alert("Link reset password telah dikirim ke email jika terdaftar.");window.location="login.php";</script>';
    exit();
}
?> 