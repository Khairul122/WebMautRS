<?php 
$isEdit = isset($evaluasiData) && !empty($evaluasiData);
$pageTitle = $isEdit ? 'Edit Evaluasi' : 'Tambah Evaluasi';
$formAction = $isEdit ? 'update' : 'store';

$currentValues = [];
if ($isEdit) {
    foreach ($evaluasiData as $eval) {
        $currentValues[$eval['kriteria_id']] = $eval['nilai'];
    }
    $selectedRsId = $evaluasiData[0]['rs_id'];
    $selectedTahun = $evaluasiData[0]['tahun'];
}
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
                    <a href="index.php?controller=Evaluasi&action=index" class="btn btn-secondary btn-sm">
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
                    
                    <form action="index.php?controller=Evaluasi&action=<?= $formAction ?>" method="POST" id="evaluasiForm">
                      <div class="row">
                        <div class="col-lg-8">
                          <div class="card card-rounded">
                            <div class="card-body">
                              <h5 class="card-title"><?= $pageTitle ?></h5>
                              
                              <div class="row mb-4">
                                <div class="col-md-6">
                                  <div class="mb-3">
                                    <label for="rs_id" class="form-label">
                                      <i class="mdi mdi-hospital-building me-2"></i>Rumah Sakit
                                    </label>
                                    <select name="rs_id" id="rs_id" class="form-select" <?= $isEdit ? 'disabled' : 'required' ?>>
                                      <option value="">Pilih Rumah Sakit</option>
                                      <?php foreach ($rumahSakit as $rs): ?>
                                        <option value="<?= $rs['id'] ?>" <?= ($isEdit && $selectedRsId == $rs['id']) ? 'selected' : '' ?>>
                                          <?= htmlspecialchars($rs['kode_rs']) ?> - <?= htmlspecialchars($rs['nama_rs']) ?>
                                        </option>
                                      <?php endforeach; ?>
                                    </select>
                                    <?php if ($isEdit): ?>
                                      <input type="hidden" name="rs_id" value="<?= $selectedRsId ?>">
                                    <?php endif; ?>
                                  </div>
                                </div>
                                
                                <div class="col-md-6">
                                  <div class="mb-3">
                                    <label for="tahun" class="form-label">
                                      <i class="mdi mdi-calendar me-2"></i>Tahun Evaluasi
                                    </label>
                                    <input type="number" 
                                           name="tahun" 
                                           id="tahun" 
                                           class="form-control" 
                                           placeholder="2024" 
                                           value="<?= $isEdit ? $selectedTahun : date('Y') ?>"
                                           min="2000" 
                                           max="<?= date('Y') + 5 ?>"
                                           <?= $isEdit ? 'readonly' : 'required' ?>>
                                    <?php if ($isEdit): ?>
                                      <input type="hidden" name="tahun" value="<?= $selectedTahun ?>">
                                    <?php endif; ?>
                                  </div>
                                </div>
                              </div>

                              <div class="mb-3">
                                <h6 class="mb-3">
                                  <i class="mdi mdi-clipboard-list me-2"></i>Nilai Kriteria
                                  <?php if ($isEdit): ?>
                                    <span class="badge badge-info ms-2"><?= htmlspecialchars($selectedRs['nama_rs']) ?> - <?= $selectedTahun ?></span>
                                  <?php endif; ?>
                                </h6>
                                
                                <div class="table-responsive">
                                  <table class="table table-bordered">
                                    <thead class="table-light">
                                      <tr>
                                        <th style="width: 15%">Kode</th>
                                        <th style="width: 45%">Nama Kriteria</th>
                                        <th style="width: 15%">Jenis</th>
                                        <th style="width: 25%">Nilai</th>
                                      </tr>
                                    </thead>
                                    <tbody>
                                      <?php foreach ($kriteria as $k): ?>
                                      <tr>
                                        <td>
                                          <span class="badge badge-primary"><?= htmlspecialchars($k['kode_kriteria']) ?></span>
                                        </td>
                                        <td><?= htmlspecialchars($k['nama_kriteria']) ?></td>
                                        <td>
                                          <?php if ($k['jenis'] === 'benefit'): ?>
                                            <span class="badge badge-success">Benefit</span>
                                          <?php else: ?>
                                            <span class="badge badge-warning">Cost</span>
                                          <?php endif; ?>
                                        </td>
                                        <td>
                                          <input type="number" 
                                                 name="kriteria[<?= $k['id'] ?>]" 
                                                 class="form-control" 
                                                 placeholder="Masukkan nilai" 
                                                 value="<?= isset($currentValues[$k['id']]) ? $currentValues[$k['id']] : '' ?>"
                                                 step="0.01"
                                                 min="0">
                                        </td>
                                      </tr>
                                      <?php endforeach; ?>
                                    </tbody>
                                  </table>
                                </div>
                              </div>
                              
                              <div class="d-flex justify-content-end gap-2">
                                <a href="index.php?controller=Evaluasi&action=index" class="btn btn-secondary">
                                  <i class="mdi mdi-close"></i> Batal
                                </a>
                                <button type="submit" class="btn btn-primary">
                                  <i class="mdi mdi-content-save"></i> <?= $isEdit ? 'Update' : 'Simpan' ?>
                                </button>
                              </div>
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
                                  <span>Total Evaluasi:</span>
                                  <span class="fw-bold"><?= $summary['total_evaluasi'] ?></span>
                                </div>
                                <div class="d-flex justify-content-between">
                                  <span>RS Terevaluasi:</span>
                                  <span class="fw-bold"><?= $summary['total_rs_evaluated'] ?></span>
                                </div>
                              </div>
                              
                              <hr>
                              
                              <h6 class="mb-3">Tips Pengisian:</h6>
                              <ul class="list-unstyled">
                                <li class="mb-2">
                                  <i class="mdi mdi-check-circle text-success me-2"></i>
                                  <small>Pilih rumah sakit dan tahun evaluasi</small>
                                </li>
                                <li class="mb-2">
                                  <i class="mdi mdi-check-circle text-success me-2"></i>
                                  <small>Isi nilai untuk semua kriteria</small>
                                </li>
                                <li class="mb-2">
                                  <i class="mdi mdi-check-circle text-success me-2"></i>
                                  <small>Nilai dapat berupa desimal (contoh: 85.5)</small>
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
                                  Evaluasi disimpan per rumah sakit per tahun. Jika sudah ada evaluasi untuk kombinasi yang sama, data akan diupdate.
                                </small>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </form>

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
    const form = document.getElementById('evaluasiForm');
    const rsSelect = document.getElementById('rs_id');
    const tahunInput = document.getElementById('tahun');
    
    form.addEventListener('submit', function(e) {
      const rsId = rsSelect.value;
      const tahun = tahunInput.value;
      
      if (!rsId || !tahun) {
        e.preventDefault();
        alert('Rumah sakit dan tahun evaluasi harus dipilih');
        return false;
      }
      
      const kriteriaInputs = document.querySelectorAll('input[name^="kriteria["]');
      let hasValue = false;
      
      kriteriaInputs.forEach(function(input) {
        if (input.value && input.value.trim() !== '') {
          hasValue = true;
        }
      });
      
      if (!hasValue) {
        e.preventDefault();
        alert('Minimal satu kriteria harus diisi nilainya');
        return false;
      }
    });
    
    document.querySelectorAll('input[name^="kriteria["]').forEach(function(input) {
      input.addEventListener('input', function() {
        if (this.value < 0) {
          this.value = 0;
        }
      });
    });
  });
  </script>
</body>

</html>