<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// function cekAkses($role_wajib) {
//     // Jika tidak ada session, tendang ke login
//     if (!isset($_SESSION['user_id'])) {
//         header("Location: ../login.php?msg=login_dulu");
//         exit;
//     }

//     // Cek apakah role sesuai (pemilik/admin)
//     if ($_SESSION['role'] !== $role_wajib) {
//         header("Location: ../login.php?msg=akses_ditolak");
//         exit;
//     }
// }

function cekAkses(...$roles) {
    // Jika tidak ada session, tendang ke login
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../login.php?msg=login_dulu");
        exit;
    }

    // Cek apakah role sesuai dengan salah satu yang diizinkan
    if (!in_array($_SESSION['role'], $roles)) {
        header("Location: ../login.php?msg=akses_ditolak");
        exit;
    }
}