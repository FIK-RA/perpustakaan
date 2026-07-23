<script src="https://unpkg.com/feather-icons"></script>
<script>
    feather.replace();
</script>
<?php
include '../koneksi.php';
$id = $_GET['id'];
$query_buku = mysqli_query($koneksi, "SELECT*FROM buku WHERE id_buku='$id'");
$data_buku = mysqli_fetch_array($query_buku);
?>
<h4>Edit Data Buku</h4>
<form action="#" method="post">
    <input value="<?= $data_buku['judul_buku'] ?>" type="text" name="judul_buku" class="form-control mb-2"
        placeholder="Masukkan Judul Buku" required>
    <input value="<?= $data_buku['pengarang'] ?>" type="text" name="pengarang" class="form-control mb-2"
        placeholder="Masukkan Pengarang" required>
    <input value="<?= $data_buku['penerbit'] ?>" type="text" name="penerbit" class="form-control mb-2"
        placeholder="Masukkan Penerbit" required>
    <input value="<?= $data_buku['tahun_terbit'] ?>" maxlength="4" type="text" name="tahun_terbit"
        class="form-control mb-2" placeholder="Masukkan Tahun Terbit" required>
    <button type="submit" name="tombol" class="btn btn-primary"><i data-feather="save"></i> Simpan</button>
</form>

<?php
if (isset($_POST['tombol'])) {
    $judul_buku = $_POST['judul_buku'];
    $pengarang = $_POST['pengarang'];
    $penerbit = $_POST['penerbit'];
    $tahun_terbit = $_POST['tahun_terbit'];
    include '../koneksi.php';
    $query = "UPDATE buku SET judul_buku='$judul_buku',pengarang='$pengarang',penerbit='$penerbit',tahun_terbit='$tahun_terbit' WHERE id_buku='$id_buku'";
    $data = mysqli_query($koneksi, $query);
    if ($data) {
        echo "<script>alert(' Data Berhasil Disimpan'); window.location.assign('?halaman=data_buku');</script>";
    } else {
        echo "<script>alert(' Data Gagal Disimpan'); window.location.assign('?halaman=data_buku');</script>";
    }
}