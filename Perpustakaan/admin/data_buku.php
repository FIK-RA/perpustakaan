<script src="https://unpkg.com/feather-icons"></script>
<h4>Data Buku</h4>
<a href="?halaman=input_buku" class="btn btn-secondary"><i data-feather="plus"></i> Tambah Data Buku</a>
</a>
<table class="table table-bordered mt-3">
    <tr class="fw-bold">
        <td>No</td>
        <td>Judul Buku</td>
        <td>Pengarang</td>
        <td>Penerbit</td>
        <td>Tahun Terbit</td>
        <td>Status</td>
        <td>Kelola</td>
    </tr>
    <?php
    include '../koneksi.php';
    $no = 1;
    $query = "SELECT*FROM buku ORDER BY id_buku DESC";
    $data = mysqli_query($koneksi, $query);
    foreach ($data as $buku) { ?>
        <tr>
            <td><?= $no++; ?> </td>
            <td><?= $buku['judul_buku'] ?></td>
            <td><?= $buku['pengarang'] ?></td>
            <td><?= $buku['penerbit'] ?></td>
            <td><?= $buku['tahun_terbit'] ?></td>
            <td><?= $buku['status'] ?></td>
            <td>
                <a class="btn btn-warning" href="?halaman=edit_buku&id=<?= $buku['id_buku'] ?>"><i
                        data-feather="edit-3"></i> Edit</a>
                <a onclick="return confirm('Anda Yakin?')" class="btn btn-danger"
                    href="?halaman=hapus_buku&id=<?= $buku['id_buku'] ?>"><i data-feather="trash"></i> Hapus</a>
            </td>
        </tr>
    <?php } ?>
</table>
<script>
    feather.replace();
</script>