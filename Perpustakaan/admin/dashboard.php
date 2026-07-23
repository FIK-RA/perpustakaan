<?php
session_start();
if (empty($_SESSION['id_admin'])) {
    header("Location:../login-admin.php");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Aplikasi Perpustakaan Sekolah Digital</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <script src="https://unpkg.com/feather-icons"></script>
</head>

<body>
    <div class="container mt-3">
        <h4>Halaman Admin - Aplikasi Perpustakaan Sekolah Digital</h4>
        <!-- membuat menu -->
        <a href="dashboard.php" class="btn btn-success text-white"><i data-feather="home"></i> Dashboard</a>
        <a href="?halaman=data_buku" class="btn btn-primary text-white"><i data-feather="book"></i> Buku</a>
        <a href="?halaman=data_anggota" class="btn btn-info text-white"><i data-feather="users"></i> Anggota</a>
        <a href="?halaman=data_peminjaman" class="btn btn-warning text-white"><i data-feather="list"></i> Peminjaman</a>
        <a href="logout.php" class="btn btn-danger text-white"><i data-feather="log-out"></i> Logout</a>
        <!-- membuat misi halman secara otomatis-->
        <div class="card p-3 mt-3">
            <?php
            //mengambil parameter
            $halaman = isset($_GET['halaman']) ? $_GET['halaman'] : '';
            //cari file ada atau tidak
            if (file_exists($halaman . ".php")) {
                //jika ada panggil file yang namanya sama dengan GET
                include $halaman . ".php";
            } else { //jika file tidak ada
                ?>
                <h4>Selamat Datang <?= $_SESSION['nama_admin']; ?> 👋</h4>
                <p class="text-justify text-muted">
                    Selamat datang di halaman admin perpustakaan digital sekolah.
                </p>
            <?php } ?>
        </div>
    </div>
</body>

</html>
<script>
    feather.replace();
</script>