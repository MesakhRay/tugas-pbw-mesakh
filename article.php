<div class="container pt-3">
  <!-- Input Pencarian -->
  <div class="row mb-3">
    <div class="col-md-5 ms-auto">
      <div class="input-group shadow-sm">
        <input type="text" id="search" class="form-control" placeholder="Cari judul, isi, tanggal, atau penulis...">
        <span class="input-group-text bg-primary text-white">
          <i class="bi bi-search"></i>
        </span>
      </div>
    </div>
  </div>

  <!-- Tabel Data -->
  <div class="table-responsive shadow-sm rounded">
    <table class="table table-bordered table-hover align-middle bg-white mb-0">
      <thead class="table-primary text-center">
        <tr>
          <th style="width: 5%;">No</th>
          <th style="width: 22%;">Judul</th>
          <th style="width: 45%;">Isi</th>
          <th style="width: 16%;">Gambar</th>
          <th style="width: 12%;">Aksi</th>
        </tr>
      </thead>
      <tbody id="result">
        <?php
        $sql = "SELECT * FROM article ORDER BY tanggal DESC";
        $hasil = $conn->query($sql);

        $no = 1;
        while ($row = $hasil->fetch_assoc()) {
        ?>
          <tr>
            <td class="text-center fw-semibold"><?= $no++ ?></td>
            <td>
              <strong class="text-primary"><?= htmlspecialchars($row["judul"]) ?></strong>
              <div class="small text-muted mt-1">
                <div><i class="bi bi-clock"></i> <?= htmlspecialchars($row["tanggal"]) ?></div>
                <div><i class="bi bi-person"></i> <?= htmlspecialchars($row["username"]) ?></div>
              </div>
            </td>
            <td style="text-align: justify; line-height: 1.6;">
              <?= nl2br(htmlspecialchars($row["isi"])) ?>
            </td>
            <td class="text-center">
              <?php
              if (!empty($row["gambar"]) && file_exists('img/' . $row["gambar"])) {
                  echo '<img src="img/' . htmlspecialchars($row["gambar"]) . '" class="img-fluid rounded shadow-sm" alt="Gambar Artikel" style="max-height: 100px; object-fit: cover;">';
              } else {
                  echo '<span class="badge text-bg-secondary fw-normal">Tidak ada gambar</span>';
              }
              ?>
            </td>
            <td class="text-center">
              <div class="d-flex justify-content-center gap-1">
                <a href="admin.php?page=article&edit=<?= $row['id']; ?>" class="btn btn-warning btn-sm" title="Edit">
                  <i class="bi bi-pencil-fill"></i>
                </a>
                <a href="admin.php?page=article&hapus=<?= $row['id']; ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Yakin ingin menghapus artikel ini?')">
                  <i class="bi bi-trash-fill"></i>
                </a>
              </div>
            </td>
          </tr>
        <?php
        }
        ?>

        <?php if ($hasil->num_rows == 0) { ?>
          <tr>
            <td colspan="5" class="text-center text-muted py-4">Belum ada data artikel.</td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</div>

<!-- jQuery & Script AJAX Pencarian -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
  $(document).ready(function() {
    $('#search').on('keyup', function() {
      let keyword = $(this).val();
      $.ajax({
        url: "article_search.php",
        method: "POST",
        data: {
          keyword: keyword
        },
        success: function(data) {
          $('#result').html(data);
        }
      });
    });
  });
</script>
