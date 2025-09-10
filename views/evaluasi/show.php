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
                  <h4 class="card-title mb-0">Detail Evaluasi</h4>
                  <div>
                    <a href="index.php?controller=Evaluasi&action=edit&rs_id=<?= $evaluasiData[0]['rs_id'] ?>&tahun=<?= $evaluasiData[0]['tahun'] ?>" class="btn btn-warning btn-sm me-2">
                      <i class="mdi mdi-pencil"></i> Edit
                    </a>
                    <a href="index.php?controller=Evaluasi&action=index" class="btn btn-secondary btn-sm">
                      <i class="mdi mdi-arrow-left"></i> Kembali
                    </a>
                  </div>
                </div>

                <div class="tab-content tab-content-basic">
                  <div class="tab-pane fade show active">
                    
                    <div class="row">
                      <div class="col-lg-8">
                        <div class="card card-rounded">
                          <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-4">
                              <div>
                                <h5 class="card-title mb-2">
                                  <i class="mdi mdi-hospital-building me-2"></i><?= htmlspecialchars($selectedRs['nama_rs']) ?>
                                </h5>
                                <p class="text-muted mb-0">
                                  <span class="badge badge-primary me-2"><?= htmlspecialchars($selectedRs['kode_rs']) ?></span>
                                  Evaluasi Tahun <span class="fw-bold"><?= $evaluasiData[0]['tahun'] ?></span>
                                </p>
                              </div>
                              <div class="text-end">
                                <small class="text-muted">
                                  Diinput: <?= date('d/m/Y H:i', strtotime($evaluasiData[0]['created_at'])) ?>
                                </small>
                              </div>
                            </div>
                            
                            <h6 class="mb-3">
                              <i class="mdi mdi-clipboard-list me-2"></i>Detail Nilai Kriteria
                            </h6>
                            
                            <div class="table-responsive">
                              <table class="table table-striped">
                                <thead>
                                  <tr>
                                    <th style="width: 15%">Kode</th>
                                    <th style="width: 45%">Nama Kriteria</th>
                                    <th style="width: 15%">Jenis</th>
                                    <th style="width: 15%">Bobot</th>
                                    <th style="width: 10%">Nilai</th>
                                  </tr>
                                </thead>
                                <tbody>
                                  <?php foreach ($evaluasiData as $data): ?>
                                  <tr>
                                    <td>
                                      <span class="badge badge-primary"><?= htmlspecialchars($data['kode_kriteria']) ?></span>
                                    </td>
                                    <td><?= htmlspecialchars($data['nama_kriteria']) ?></td>
                                    <td>
                                      <?php if ($data['jenis'] === 'benefit'): ?>
                                        <span class="badge badge-success">Benefit</span>
                                      <?php else: ?>
                                        <span class="badge badge-warning">Cost</span>
                                      <?php endif; ?>
                                    </td>
                                    <td>
                                      <span class="fw-bold"><?= number_format($data['bobot'], 2) ?></span>
                                      <small class="text-muted">(<?= number_format($data['bobot'] * 100, 0) ?>%)</small>
                                    </td>
                                    <td>
                                      <span class="fw-bold text-primary"><?= number_format($data['nilai'], 2) ?></span>
                                    </td>
                                  </tr>
                                  <?php endforeach; ?>
                                </tbody>
                              </table>
                            </div>
                          </div>
                        </div>
                      </div>
                      
                      <div class="col-lg-4">
                        <div class="card card-rounded">
                          <div class="card-body">
                            <h5 class="card-title">
                              <i class="mdi mdi-chart-line me-2"></i>Statistik Evaluasi
                            </h5>
                            
                            <div class="mb-3">
                              <div class="d-flex justify-content-between mb-2">
                                <span>Jumlah Kriteria:</span>
                                <span class="fw-bold"><?= count($evaluasiData) ?></span>
                              </div>
                              <div class="d-flex justify-content-between mb-2">
                                <span>Nilai Tertinggi:</span>
                                <span class="fw-bold text-success"><?= number_format(max(array_column($evaluasiData, 'nilai')), 2) ?></span>
                              </div>
                              <div class="d-flex justify-content-between mb-2">
                                <span>Nilai Terendah:</span>
                                <span class="fw-bold text-danger"><?= number_format(min(array_column($evaluasiData, 'nilai')), 2) ?></span>
                              </div>
                              <div class="d-flex justify-content-between mb-2">
                                <span>Rata-rata Nilai:</span>
                                <span class="fw-bold text-info"><?= number_format(array_sum(array_column($evaluasiData, 'nilai')) / count($evaluasiData), 2) ?></span>
                              </div>
                            </div>
                            
                            <hr>
                            
                            <h6 class="mb-3">Breakdown Kriteria:</h6>
                            <div class="mb-3">
                              <?php 
                              $benefitCount = 0;
                              $costCount = 0;
                              foreach ($evaluasiData as $data) {
                                if ($data['jenis'] === 'benefit') $benefitCount++;
                                else $costCount++;
                              }
                              ?>
                              <div class="d-flex justify-content-between mb-2">
                                <span><i class="mdi mdi-trending-up text-success me-1"></i>Benefit:</span>
                                <span class="badge badge-success"><?= $benefitCount ?></span>
                              </div>
                              <div class="d-flex justify-content-between">
                                <span><i class="mdi mdi-trending-down text-warning me-1"></i>Cost:</span>
                                <span class="badge badge-warning"><?= $costCount ?></span>
                              </div>
                            </div>
                            
                            <div class="alert alert-info">
                              <small>
                                <i class="mdi mdi-information me-2"></i>
                                Data evaluasi ini dapat digunakan untuk proses perhitungan ranking menggunakan metode WSM.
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
</body>

</html>