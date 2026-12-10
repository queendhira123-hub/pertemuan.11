<?php
// users/dataUser.php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

$user_name = $_SESSION['user_name'] ?? 'Pengguna';

// Pencarian berdasarkan nama atau email
$keyword = trim($_GET['q'] ?? '');
$like    = '%' . $keyword . '%';

$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE name LIKE ? OR email LIKE ?");
mysqli_stmt_bind_param($stmt, "ss", $like, $like);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Users - PWeb Akademik</title>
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
            <h2 style="color:#1F4E79;margin-bottom:15px">Data Users</h2>

            <form method="GET" action="dataUser.php" style="margin-bottom:15px">
                <input type="text" name="q" placeholder="Cari nama atau email..."
                       value="<?= htmlspecialchars($keyword) ?>"
                       style="padding:8px;width:260px">
                <button type="submit" class="btn btn-primary"
                        style="display:inline-block;width:auto">Cari</button>
                <?php if ($keyword !== ''): ?>
                    <a href="dataUser.php">Reset</a>
                <?php endif; ?>
            </form>

            <?php if (mysqli_num_rows($result) === 0): ?>
                <div class="alert alert-error">
                    <?php if ($keyword !== ''): ?>
                        Tidak ada user yang cocok dengan pencarian
                        "<?= htmlspecialchars($keyword) ?>".
                    <?php else: ?>
                        Belum ada user terdaftar.
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Alamat</th>
                            <th>Tanggal Daftar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= htmlspecialchars($row['email']) ?></td>
                                <td><?= htmlspecialchars($row['address'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($row['created_at'] ?? '-') ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <p style="margin-top:10px">
                    <?= mysqli_num_rows($result) ?> user ditemukan.
                </p>
            <?php endif; ?>
        </div>
    </div>
    <script src="../assets/js/script.js"></script>
</body>
</html>