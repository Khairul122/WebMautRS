<?php 
$isEdit = isset($rumahSakit);
$pageTitle = $isEdit ? 'Edit Rumah Sakit' : 'Tambah Rumah Sakit';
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
                    <a href="index.php?controller=RumahSakit&action=index" class="btn btn-secondary btn-sm">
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
                            
                            <form action="index.php?controller=RumahSakit&action=<?= $formAction ?>" method="POST" id="rumahSakitForm">
                              <?php if ($isEdit): ?>
                                <input type="hidden" name="id" value="<?= $rumahSakit['id'] ?>">
                              <?php endif; ?>
                              
                              <div class="row">
                                <div class="col-md-6">
                                  <div class="mb-3">
                                    <label for="kode_rs" class="form-label">
                                      <i class="mdi mdi-code-tags me-2"></i>Kode Rumah Sakit
                                    </label>
                                    <input type="text" 
                                           name="kode_rs" 
                                           id="kode_rs" 
                                           class="form-control" 
                                           placeholder="Contoh: RS001" 
                                           value="<?= $isEdit ? htmlspecialchars($rumahSakit['kode_rs']) : '' ?>"
                                           maxlength="10"
                                           style="text-transform: uppercase;"
                                           required>
                                    <div class="form-text">Kode unik untuk rumah sakit (maksimal 10 karakter)</div>
                                  </div>
                                </div>
                                
                                <div class="col-md-6">
                                  <div class="mb-3">
                                    <label for="nama_rs" class="form-label">
                                      <i class="mdi mdi-hospital-building me-2"></i>Nama Rumah Sakit
                                    </label>
                                    <input type="text" 
                                           name="nama_rs" 
                                           id="nama_rs" 
                                           class="form-control" 
                                           placeholder="Masukkan nama rumah sakit" 
                                           value="<?= $isEdit ? htmlspecialchars($rumahSakit['nama_rs']) : '' ?>"
                                           maxlength="100"
                                           required>
                                    <div class="form-text">Nama lengkap rumah sakit</div>
                                  </div>
                                </div>
                              </div>
                              
                              <div class="mb-4">
                                <label for="alamat" class="form-label">
                                  <i class="mdi mdi-map-marker me-2"></i>Alamat
                                </label>
                                <textarea name="alamat" 
                                          id="alamat" 
                                          class="form-control" 
                                          rows="4"
                                          placeholder="Masukkan alamat lengkap rumah sakit"><?= $isEdit ? htmlspecialchars($rumahSakit['alamat']) : '' ?></textarea>
                                <div class="form-text">Alamat lengkap rumah sakit (opsional)</div>
                              </div>
                              
                              <div class="d-flex justify-content-end gap-2">
                                <a href="index.php?controller=RumahSakit&action=index" class="btn btn-secondary">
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
                              <i class="mdi mdi-information me-2"></i>Informasi
                            </h5>
                            
                            <div class="mb-3">
                              <div class="d-flex justify-content-between">
                                <span>Total Rumah Sakit:</span>
                                <span class="fw-bold"><?= $summary['total_rumah_sakit'] ?></span>
                              </div>
                            </div>
                            
                            <hr>
                            
                            <h6 class="mb-3">Tips Pengisian:</h6>
                            <ul class="list-unstyled">
                              <li class="mb-2">
                                <i class="mdi mdi-check-circle text-success me-2"></i>
                                <small>Kode rumah sakit harus unik</small>
                              </li>
                              <li class="mb-2">
                                <i class="mdi mdi-check-circle text-success me-2"></i>
                                <small>Nama rumah sakit wajib diisi</small>
                              </li>
                              <li class="mb-2">
                                <i class="mdi mdi-check-circle text-success me-2"></i>
                                <small>Alamat bersifat opsional</small>
                              </li>
                              <li class="mb-2">
                                <i class="mdi mdi-check-circle text-success me-2"></i>
                                <small>Gunakan nama yang jelas dan mudah diidentifikasi</small>
                              </li>
                            </ul>
                            
                            <div class="alert alert-info">
                              <small>
                                <i class="mdi mdi-lightbulb me-2"></i>
                                Contoh kode: RS001, RSUD001, RSIA001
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
    const kodeInput = document.getElementById('kode_rs');
    
    kodeInput.addEventListener('input', function() {
      this.value = this.value.toUpperCase();
    });
    
    document.getElementById('rumahSakitForm').addEventListener('submit', function(e) {
      const kode = kodeInput.value.trim();
      const nama = document.getElementById('nama_rs').value.trim();
      
      if (!kode || !nama) {
        e.preventDefault();
        alert('Kode rumah sakit dan nama rumah sakit harus diisi');
        return false;
      }
    });
  });
  </script>
</body>

</html>