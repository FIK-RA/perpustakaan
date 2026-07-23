<script src="https://unpkg.com/feather-icons"></script>
<h4> Data Anggota</h4>
<a href="?halaman=input_anggota" class="btn btn-secondary">
    Tambah Data Anggota
</a>

<table class="table table-bordered mt-3">
    <tr class="fw-bold">
        <td>No</td>
        <td>NIS</td>
        <td>Nama Anggota</td>
        <td>Username</td>
        <td>Password</td>
        <td>Kelas</td>
        <td>Kelola</td>
    </tr>
    <?php
    include '../koneksi.php';
    $no = 1;
    // Mengambil data dari tabel anggota diurutkan dari ID terbaru
    $query = "SELECT * FROM anggota ORDER BY id_anggota DESC";
    $data = mysqli_query($koneksi, $query);

    foreach ($data as $anggota) { ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $anggota['nis'] ?></td>
            <td><?= $anggota['nama_anggota'] ?></td>
            <td><?= $anggota['username'] ?></td>
            <td><?= $anggota['password'] ?></td>
            <td><?= $anggota['kelas'] ?></td>
            <td>
                <!-- Tombol Edit -->
                <a class="btn btn-warning" href="?halaman=edit_anggota&id=<?= $anggota['id_anggota'] ?>"><i
                        data-feather="edit-3"></i> Edit</a>
                <!-- Tombol Hapus dengan konfirmasi -->
                <a class="btn btn-danger" onclick="return confirm('Yakin data dihapus')"
                    href="?halaman=hapus_anggota&id=<?= $anggota['id_anggota'] ?>"><i data-feather="trash"></i> Hapus</a>
            </td>
        </tr>
    <?php } ?>
</table>
<script>
    feather.replace();
</script>