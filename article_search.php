<?php
include "koneksi.php";

$keyword = isset($_POST['keyword']) ? $_POST['keyword'] : '';

$sql = "SELECT * FROM article 
        WHERE judul LIKE ? OR isi LIKE ? OR tanggal LIKE ? OR username LIKE ?
        ORDER BY tanggal DESC";

$stmt = $conn->prepare($sql);
$search = "%" . $keyword . "%";
$stmt->bind_param("ssss", $search, $search, $search, $search);
$stmt->execute();
$hasil = $stmt->get_result();

$no = 1;
while ($row = $hasil->fetch_assoc()) {
?>
    <tr>
        <td><?= $no++ ?></td>
        <td>
            <strong><?= htmlspecialchars($row["judul"]) ?></strong><br>
            pada : <?= htmlspecialchars($row["tanggal"]) ?><br>
            oleh : <?= htmlspecialchars($row["username"]) ?>
        </td>
        <td><?= htmlspecialchars($row["isi"]) ?></td>
        <td>
            <?php
            if ($row["gambar"] != '') {
                if (file_exists('img/' . $row["gambar"])) {
                    echo '<img src="img/' . htmlspecialchars($row["gambar"]) . '" class="img-fluid" alt="Gambar Artikel">';
                }
            }
            ?>
        </td>
        <td>
            <!-- Sesuaikan tombol edit/hapus dengan punyamu -->
            <a href="#" title="edit" class="badge rounded-pill text-bg-success" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row["id"] ?>"><i class="bi bi-pencil"></i></a>
            <a href="#" title="delete" class="badge rounded-pill text-bg-danger" data-bs-toggle="modal" data-bs-target="#modalHapus<?= $row["id"] ?>"><i class="bi bi-x-circle"></i></a>
        </td>
    </tr>
<?php
}
$stmt->close();
$conn->close();
?>
