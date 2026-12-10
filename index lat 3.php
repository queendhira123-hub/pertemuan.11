<?php
// users/index.php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

$user_name  = $_SESSION['user_name'] ?? 'Pengguna';
$user_email = $_SESSION['user_email'] ?? '-';

// Total user terdaftar
$resTotal   = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users");
$total_user = mysqli_fetch_assoc($resTotal)['total'];

// 3 user terakhir mendaftar
$resLatest = mysqli_query($conn, "SELECT name, email, created_at FROM users
                                  ORDER BY created_at DESC, id DESC LIMIT 3");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - PWeb Akademik</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <a href="index.php" class="brand">PWeb Akademik</a>
        <div>
            <span style="color:#cce0f5;font-size:14px">
                Halo, <?= htmlspecialchars($user_name) ?>
            </span>
            <a href="dataUser.php">Data Users</a>
            <a href="../auth/logout.php">Logout</a>
        </div>
    </nav>

    <div class="container">
        <div class="table-wrapper">
            <h2 style="color:#1F4E79;margin-bottom:15px">
                Selamat Datang, <?= htmlspecialchars($user_name) ?>!
            </h2>
            <p>
                Anda telah berhasil login sebagai:
                <strong><?= htmlspecialchars($user_email) ?></strong>
            </p>
            <br>
            <a href="dataUser.php" class="btn btn-primary"
               style="display:inline-block;width:auto">
                Lihat Data Users
            </a>

            <br><br>
            <h3 style="color:#1F4E79;margin-bottom:10px">Statistik</h3>
            <p>Total pengguna terdaftar: <strong><?= $total_user ?></strong></p>

            <h3 style="color:#1F4E79;margin:20px 0 10px">3 User Terakhir Mendaftar</h3>
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Tanggal Daftar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($resLatest)): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= htmlspecialchars($row['created_at']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
    <script src="../assets/js/script.js"></script>
</body>
</html>