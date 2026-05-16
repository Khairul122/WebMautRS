<?php 
$isEdit = isset($kriteria);
$pageTitle = $isEdit ? 'Edit Kriteria' : 'Tambah Kriteria';
$formAction = $isEdit ? 'update' : 'store';
?>

<?php include('template/header.php'); ?>

<body class="with-welcome-text">
  <div class="container-scroller">
    <?php include 'template/navbar.php'; ?>
    <div class="container-fluid page-body-wrapper">
      <?php include 'template/setting_panel.php'; ?>
      <?php include 'template/sidebar.php'; ?>
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
            <div class="col-sm-12">
              <div class="home-tab">
                <div class="d-sm-flex align-items-center justify-content-between border-bottom">
                  <h4 class="card-title mb-0"><?= $pageTitle ?></h4>
                  <div>
                    <a href="index.php?controller=Kriteria&action=index" class="btn btn-secondary btn-sm">
                      <i class="mdi mdi-arrow-left"></i> Kembali
                    </a>
                  </div>
                </div>
                
                <?php if (isset($_GET['error'])): ?>
                  <div class="alert alert-danger mt-3">
                    <i class="mdi mdi-alert-circle me-2"></i><?= htmlspecialchars($_GET['error']) ?>
                  </div>
                <?php endif; ?>

                <div class="tab-content tab-content-basic">
                  <div class="tab-pane fade show active">
                    
                    <div class="row">
                      <div class="col-lg-8">
                        <div class="card card-rounded">
                          <div class="card-body">
                            <h5 class="card-title"><?= $pageTitle ?></h5>
                            
                            <form action="index.php?controller=Kriteria&action=<?= $formAction ?>" method="POST" id="kriteriaForm">
                              <?php if ($isEdit): ?>
                                <input type="hidden" name="id" value="<?= $kriteria['id'] ?>">
                              <?php endif; ?>
                              
                              <div class="row">
                                <div class="col-md-6">
                                  <div class="mb-3">
                                    <label for="kode_kriteria" class="form-label">
                                      <i class="mdi mdi-code-tags me-2"></i>Kode Kriteria
                                    </label>
                                    <input type="text" 
                                           name="kode_kriteria" 
                                           id="kode_kriteria" 
                                           class="form-control" 
                                           placeholder="Contoh: C01" 
                                           value="<?= $isEdit ? htmlspecialchars($kriteria['kode_kriteria']) : '' ?>"
                                           maxlength="10"
                                           style="text-transform: uppercase;"
                                           required>
                                    <div class="form-text">Kode unik untuk kriteria (maksimal 10 karakter)</div>
                                  </div>
                                </div>
                                
                                <div class="col-md-6">
                                  <div class="mb-3">
                                    <label for="jenis" class="form-label">
                                      <i class="mdi mdi-swap-horizontal me-2"></i>Jenis Kriteria
                                    </label>
                                    <select name="jenis" id="jenis" class="form-select" required>
                                      <option value="">Pilih Jenis Kriteria</option>
                                      <option value="benefit" <?= ($isEdit && $kriteria['jenis'] === 'benefit') ? 'selected' : '' ?>>
                                        Benefit (Semakin tinggi semakin baik)
                                      </option>
                                      <option value="cost" <?= ($isEdit && $kriteria['jenis'] === 'cost') ? 'selected' : '' ?>>
                                        Cost (Semakin rendah semakin baik)
                                      </option>
                                    </select>
                                    <?php if ($isEdit): ?>
                                    <div class="alert alert-warning mt-2 py-2">
                                      <small><i class="mdi mdi-alert me-1"></i>
                                        <strong>Perhatian:</strong> Mengubah jenis kriteria akan mempengaruhi seluruh hasil perhitungan MAUT. Pastikan perubahan ini sudah sesuai dengan definisi kriteria dalam penelitian.
                                      </small>
                                    </div>
                                    <?php endif; ?>
                                  </div>
                                </div>
                              </div>
                              
                              <div class="mb-3">
                                <label for="nama_kriteria" class="form-label">
                                  <i class="mdi mdi-text me-2"></i>Nama Kriteria
                                </label>
                                <input type="text" 
                                       name="nama_kriteria" 
                                       id="nama_kriteria" 
                                       class="form-control" 
                                       placeholder="Masukkan nama kriteria" 
                                       value="<?= $isEdit ? htmlspecialchars($kriteria['nama_kriteria']) : '' ?>"
                                       maxlength="100"
                                       required>
                                <div class="form-text">Nama yang jelas dan deskriptif untuk kriteria</div>
                              </div>
                              
                              <div class="mb-4">
                                <label for="bobot" class="form-label">
                                  <i class="mdi mdi-scale-balance me-2"></i>Bobot Kriteria
                                </label>
                                <div class="input-group">
                                  <input type="number" 
                                         name="bobot" 
                                         id="bobot" 
                                         class="form-control" 
                                         placeholder="0.00" 
                                         value="<?= $isEdit ? $kriteria['bobot'] : '' ?>"
                                         step="0.01"
                                         min="0.01"
                                         max="1.00"
                                         required>
                                  <span class="input-group-text">/ 1.00</span>
                                </div>
                                <div class="form-text">
                                  Bobot kriteria dalam desimal (0.01 - 1.00). Total semua bobot harus = 1.00
                                </div>
                                <div id="bobotInfo" class="mt-2"></div>
                              </div>
                              
                              <div class="d-flex justify-content-end gap-2">
                                <a href="index.php?controller=Kriteria&action=index" class="btn btn-secondary">
                                  <i class="mdi mdi-close"></i> Batal
                                </a>
                                <button type="submit" class="btn btn-primary">
                                  <i class="mdi mdi-content-save"></i> <?= $isEdit ? 'Update' : 'Simpan' ?>
                                </button>
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>
                      
                      <div class="col-lg-4">
                        <div class="card card-rounded">
                          <div class="card-body">
                            <h5 class="card-title">
                              <i class="mdi mdi-information me-2"></i>Informasi Bobot
                            </h5>
                            
                            <div class="mb-3">
                              <div class="d-flex justify-content-between">
                                <span>Total Bobot Saat Ini:</span>
                                <span class="fw-bold"><?= number_format($summary['total_bobot'], 2) ?></span>
                              </div>
                              <div class="progress mt-2" style="height: 10px;">
                                <div class="progress-bar <?= $summary['total_bobot'] == 1.0 ? 'bg-success' : 'bg-warning' ?>" 
                                     style="width: <?= $summary['total_bobot'] * 100 ?>%"></div>
                              </div>
                              <small class="text-muted">
                                <?php if ($summary['total_bobot'] == 1.0): ?>
                                  ✅ Bobot sudah seimbang
                                <?php elseif ($summary['total_bobot'] < 1.0): ?>
                                  ⚠️ Masih tersisa <?= number_format(1.0 - $summary['total_bobot'], 2) ?>
                                <?php else: ?>
                                  ❌ Melebihi batas <?= number_format($summary['total_bobot'] - 1.0, 2) ?>
                                <?php endif; ?>
                              </small>
                            </div>
                            
                            <hr>
                            
                            <h6 class="mb-3">Tips Pengisian:</h6>
                            <ul class="list-unstyled">
                              <li class="mb-2">
                                <i class="mdi mdi-check-circle text-success me-2"></i>
                                <small>Kode kriteria harus unik</small>
                              </li>
                              <li class="mb-2">
                                <i class="mdi mdi-check-circle text-success me-2"></i>
                                <small>Total bobot semua kriteria = 1.00</small>
                              </li>
                              <li class="mb-2">
                                <i class="mdi mdi-check-circle text-success me-2"></i>
                                <small>Benefit: nilai tinggi = baik</small>
                              </li>
                              <li class="mb-2">
                                <i class="mdi mdi-check-circle text-success me-2"></i>
                                <small>Cost: nilai rendah = baik</small>
                              </li>
                            </ul>
                            
                            <div class="alert alert-info">
                              <small>
                                <i class="mdi mdi-lightbulb me-2"></i>
                                Contoh: Jika ada 4 kriteria dengan prioritas sama, masing-masing bobotnya 0.25
                              </small>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <?php include 'template/script.php'; ?>
  
  <script>
  document.addEventListener('DOMContentLoaded', function() {
    const bobotInput = document.getElementById('bobot');
    const bobotInfo = document.getElementById('bobotInfo');
    const kodeInput = document.getElementById('kode_kriteria');
    
    // Auto uppercase untuk kode kriteria
    kodeInput.addEventListener('input', function() {
      this.value = this.value.toUpperCase();
    });
    
    // Validasi bobot real-time
    bobotInput.addEventListener('input', function() {
      const currentValue = parseFloat(this.value) || 0;
      const currentTotal = <?= $summary['total_bobot'] ?>;
      <?php if ($isEdit): ?>
      const oldValue = <?= $kriteria['bobot'] ?>;
      const newTotal = currentTotal - oldValue + currentValue;
      <?php else: ?>
      const newTotal = currentTotal + currentValue;
      <?php endif; ?>
      
      let message = '';
      let className = '';
      
      if (newTotal > 1.0) {
        message = '⚠️ Total bobot akan melebihi 1.00 (' + newTotal.toFixed(2) + ')';
        className = 'text-danger';
      } else if (newTotal == 1.0) {
        message = '✅ Total bobot akan menjadi 1.00 (seimbang)';
        className = 'text-success';
      } else {
        message = 'ℹ️ Total bobot akan menjadi ' + newTotal.toFixed(2) + ' (tersisa ' + (1.0 - newTotal).toFixed(2) + ')';
        className = 'text-info';
      }
      
      bobotInfo.innerHTML = '<small class="' + className + '">' + message + '</small>';
    });
    
    // Form validation
    document.getElementById('kriteriaForm').addEventListener('submit', function(e) {
      const bobot = parseFloat(bobotInput.value) || 0;
      const currentTotal = <?= $summary['total_bobot'] ?>;
      <?php if ($isEdit): ?>
      const oldValue = <?= $kriteria['bobot'] ?>;
      const newTotal = currentTotal - oldValue + bobot;
      <?php else: ?>
      const newTotal = currentTotal + bobot;
      <?php endif; ?>
      
      if (newTotal > 1.0) {
        e.preventDefault();
        alert('Total bobot tidak boleh melebihi 1.00. Total akan menjadi ' + newTotal.toFixed(2));
        return false;
      }
      
      if (bobot <= 0) {
        e.preventDefault();
        alert('Bobot harus lebih besar dari 0');
        return false;
      }
    });
  });
  </script>
</body>

</html>