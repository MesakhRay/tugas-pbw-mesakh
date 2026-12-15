<div class="container pt-3">
  <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 justify-content-center">
    <?php
    $daftar_foto = [
        [
            "file" => "galeri1.jpg",
            "judul" => "Stage Performance & Crowd",
            "tanggal" => "2026"
        ],
        [
            "file" => "galeri2.jpg",
            "judul" => "Drum Session - Live Stage",
            "tanggal" => "2026"
        ],
        [
            "file" => "galeri3.jpg",
            "judul" => "Red Stage Lights",
            "tanggal" => "2026"
        ],
        [
            "file" => "galeri4.jpg",
            "judul" => "Portrait Batik",
            "tanggal" => "2026"
        ]
    ];

    foreach ($daftar_foto as $index => $foto) {
    ?>
      <div class="col">
        <div class="card h-100 border-primary shadow-sm">
          <img src="<?= htmlspecialchars($foto['file']); ?>" 
               class="card-img-top" 
               alt="<?= htmlspecialchars($foto['judul']); ?>" 
               style="height: 220px; object-fit: cover; cursor: pointer;"
               data-bs-toggle="modal" 
               data-bs-target="#modalFoto<?= $index; ?>" />
          <div class="card-body text-center">
            <h6 class="card-title fw-bold mb-1"><?= htmlspecialchars($foto['judul']); ?></h6>
            <small class="text-muted"><i class="bi bi-calendar-event"></i> <?= htmlspecialchars($foto['tanggal']); ?></small>
          </div>
        </div>
      </div>

      <div class="modal fade" id="modalFoto<?= $index; ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
          <div class="modal-content">
            <div class="modal-header bg-primary text-white">
              <h5 class="modal-title"><?= htmlspecialchars($foto['judul']); ?></h5>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-2 bg-dark">
              <img src="<?= htmlspecialchars($foto['file']); ?>" class="img-fluid rounded" alt="<?= htmlspecialchars($foto['judul']); ?>" />
            </div>
          </div>
        </div>
      </div>
    <?php } ?>
  </div>
</div>
