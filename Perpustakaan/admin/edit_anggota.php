<script src="https://unpkg.com/feather-icons"></script>
<script>
    feather.replace();
</script>
<?php
include '../koneksi.php';
$id = $_GET['id'];
$query_anggota = mysqli_query($koneksi, "SELECT*FROM anggota WHERE id_anggota='$id'");
$data_anggota = mysqli_fetch_array($query_anggota)
    ?>
<h4>Edit Data Anggota</h4>
<form action="#" method="post" class="mt-3">
    <input value="<?= $data_anggota['nis'] ?>" type="number" name="nis" class="form-control mb-2"
        placeholder="Masukkan NIS" required>
    <input value="<?= $data_anggota['nama_anggota'] ?>" type="text" name="nama_anggota" class="form-control mb-2"
        placeholder="Masukkan Username" required>
    <input value="<?= $data_anggota['username'] ?>" type="text" name="username" class="form-control mb-2"
        placeholder="Masukkan Penerbit" required>
    <input value="<?= $data_anggota['password'] ?>" type="text" name="password" class="form-control mb-2"
        placeholder="Masukkan Password" required>
    <input value="<?= $data_anggota['kelas'] ?>" type="kelas" name="kelas" class="form-control mb-2"
        placeholder="Kelas mu KING / QUEEN" required>
    <button type="submit" name="tombol" class="btn btn-primary"><i data-feather="save"></i> Simpan</button>
</form>

<?php
if (isset($_POST['tombol'])) {
    $nis = $_POST['nis'];
    $nama_anggota = $_POST['nama_anggota'];
    $username = $_POST['username'];
    $pass = $_POST['password'];
    $kelas = $_POST['kelas'];
    include '../koneksi.php';
    $query = "UPDATE anggota SET nis='$nis',nama_anggota='$nama_anggota',username='$username',password='$pass',kelas='$kelas'";
    $data = mysqli_query($koneksi, $query);
    if ($data) {
        echo "<script>alert(' Data Berhasil Disimpan'); window.location.assign('?halaman=data_anggota');</script>";
    } else {
        echo "<script>alert(' Data Gagal Disimpan'); window.location.assign('?halaman=input_anggota');</script>";
    }
}
