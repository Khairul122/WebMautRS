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
                  <h4 class="card-title mb-0">Hasil Tersimpan MAUT - Tahun <?= $hasilMaut[0]['tahun'] ?></h4>
                  <div class="d-flex flex-wrap gap-2">
                    <a href="index.php?controller=Maut&action=detail&tahun=<?= $hasilMaut[0]['tahun'] ?>" class="btn btn-primary btn-sm">
                      <i class="mdi mdi-calculator"></i> Lihat Detail Perhitungan
                    </a>
                    <div class="btn-group" role="group">
                      <button type="button" class="btn btn-success btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="mdi mdi-download"></i> Export
                      </button>
                      <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="index.php?controller=Maut&action=exportRankingPdf&tahun=<?= $hasilMaut[0]['tahun'] ?>">
                          <i class="mdi mdi-file-pdf"></i> Ranking PDF
                        </a></li>
                        <li><a class="dropdown-item" href="index.php?controller=Maut&action=exportRankingExcel&tahun=<?= $hasilMaut[0]['tahun'] ?>">
                          <i class="mdi mdi-file-excel"></i> Ranking Excel
                        </a></li>
                      </ul>
                    </div>
                    <a href="index.php?controller=Maut&action=index" class="btn btn-secondary btn-sm">
                      <i class="mdi mdi-arrow-left"></i> Kembali
                    </a>
                  </div>
                </div>

                <div class="tab-content tab-content-basic">
                  <div class="tab-pane fade show active">
                    
                    <div class="row mb-4">
                      <div class="col-lg-12">
                        <div class="card card-rounded">
                          <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                              <div>
                                <h5 class="card-title">
                                  <i class="mdi mdi-trophy me-2"></i>Ranking Rumah Sakit (Tersimpan)
                                </h5>
                                <small class="text-muted">
                                  Disimpan pada: <?= date('d/m/Y H:i', strtotime($hasilMaut[0]['created_at'])) ?>
                                </small>
                              </div>
                              <div>
                                <span class="badge badge-success">
                                  <i class="mdi mdi-database"></i> Data Tersimpan
                                </span>
                              </div>
                            </div>
                            
                            <div class="table-responsive">
                              <table class="table table-striped">
                                <thead>
                                  <tr>
                                    <th>Ranking</th>
                                    <th>Rumah Sakit</th>
                                    <th>Nilai Utilitas</th>
                                    <th>Prioritas</th>
                                    <th>Persentase</th>
                                    <th>Tanggal Hitung</th>
                                  </tr>
                                </thead>
                                <tbody>
                                  <?php foreach ($hasilMaut as $data): ?>
                                  <tr>
                                    <td>
                                      <?php if ($data['ranking'] == 1): ?>
                                        <span class="badge badge-warning">
                                          <i class="mdi mdi-trophy"></i> #<?= $data['ranking'] ?>
                                        </span>
                                      <?php elseif ($data['ranking'] <= 3): ?>
                                        <span class="badge badge-info">#<?= $data['ranking'] ?></span>
                                      <?php else: ?>
                                        <span class="badge badge-secondary">#<?= $data['ranking'] ?></span>
                                      <?php endif; ?>
                                    </td>
                                    <td>
                                      <div>
                                        <span class="badge badge-primary me-2"><?= htmlspecialchars($data['kode_rs']) ?></span>
                                        <br><strong><?= htmlspecialchars($data['nama_rs']) ?></strong>
                                      </div>
                                    </td>
                                    <td>
                                      <span class="fw-bold text-primary"><?= number_format($data['nilai_utilitas'], 2) ?></span>
                                    </td>
                                    <td>
                                      <span class="badge badge-<?= $data['priority_class'] ?>">
                                        <?= $data['priority'] ?>
                                      </span>
                                    </td>
                                    <td>
                                      <div class="progress" style="height: 20px;">
                                        <div class="progress-bar bg-<?= $data['priority_class'] ?>" 
                                             style="width: <?= $data['nilai_utilitas'] * 100 ?>%">
                                          <?= number_format($data['nilai_utilitas'] * 100, 1) ?>%
                                        </div>
                                      </div>
                                    </td>
                                    <td>
                                      <small><?= date('d/m/Y', strtotime($data['tanggal_hitung'])) ?></small>
                                    </td>
                                  </tr>
                                  <?php endforeach; ?>
                                </tbody>
                              </table>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-lg-6">
                        <div class="card card-rounded">
                          <div class="card-body">
                            <h5 class="card-title">
                              <i class="mdi mdi-chart-pie me-2"></i>Distribusi Prioritas
                            </h5>
                            <?php 
                            $priorityCounts = ['Tinggi' => 0, 'Sedang' => 0, 'Rendah' => 0];
                            foreach ($hasilMaut as $data) {
                              $priorityCounts[$data['priority']]++;
                            }
                            $total = count($hasilMaut);
                            ?>
                            <div class="mb-3">
                              <div class="d-flex justify-content-between mb-2">
                                <span><span class="badge badge-success me-2">Tinggi</span> (0.67 - 1.0)</span>
                                <span><strong><?= $priorityCounts['Tinggi'] ?></strong> RS (<?= number_format($priorityCounts['Tinggi']/$total*100, 1) ?>%)</span>
                              </div>
                              <div class="progress mb-3" style="height: 8px;">
                                <div class="progress-bar bg-success" style="width: <?= $priorityCounts['Tinggi']/$total*100 ?>%"></div>
                              </div>
                              
                              <div class="d-flex justify-content-between mb-2">
                                <span><span class="badge badge-warning me-2">Sedang</span> (0.33 - 0.66)</span>
                                <span><strong><?= $priorityCounts['Sedang'] ?></strong> RS (<?= number_format($priorityCounts['Sedang']/$total*100, 1) ?>%)</span>
                              </div>
                              <div class="progress mb-3" style="height: 8px;">
                                <div class="progress-bar bg-warning" style="width: <?= $priorityCounts['Sedang']/$total*100 ?>%"></div>
                              </div>
                              
                              <div class="d-flex justify-content-between mb-2">
                                <span><span class="badge badge-danger me-2">Rendah</span> (0.0 - 0.32)</span>
                                <span><strong><?= $priorityCounts['Rendah'] ?></strong> RS (<?= number_format($priorityCounts['Rendah']/$total*100, 1) ?>%)</span>
                              </div>
                              <div class="progress" style="height: 8px;">
                                <div class="progress-bar bg-danger" style="width: <?= $priorityCounts['Rendah']/$total*100 ?>%"></div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      
                      <div class="col-lg-6">
                        <div class="card card-rounded">
                          <div class="card-body">
                            <h5 class="card-title">
                              <i class="mdi mdi-information me-2"></i>Statistik Hasil
                            </h5>
                            <div class="mb-3">
                              <div class="d-flex justify-content-between mb-2">
                                <span>Total Rumah Sakit:</span>
                                <span class="fw-bold"><?= count($hasilMaut) ?></span>
                              </div>
                              <div class="d-flex justify-content-between mb-2">
                                <span>Nilai Utilitas Tertinggi:</span>
                                <span class="fw-bold text-success"><?= number_format(max(array_column($hasilMaut, 'nilai_utilitas')), 2) ?></span>
                              </div>
                              <div class="d-flex justify-content-between mb-2">
                                <span>Nilai Utilitas Terendah:</span>
                                <span class="fw-bold text-danger"><?= number_format(min(array_column($hasilMaut, 'nilai_utilitas')), 2) ?></span>
                              </div>
                              <div class="d-flex justify-content-between mb-2">
                                <span>Rata-rata Nilai:</span>
                                <span class="fw-bold text-info"><?= number_format(array_sum(array_column($hasilMaut, 'nilai_utilitas')) / count($hasilMaut), 2) ?></span>
                              </div>
                              <div class="d-flex justify-content-between">
                                <span>Tahun Evaluasi:</span>
                                <span class="fw-bold"><?= $hasilMaut[0]['tahun'] ?></span>
                              </div>
                            </div>
                            
                            <div class="alert alert-info">
                              <small>
                                <i class="mdi mdi-database me-2"></i>
                                Data ini tersimpan permanen di database dan dapat digunakan untuk analisis lebih lanjut.
                              </small>
                            </div>
                            
                            <div class="d-grid gap-2">
                              <a href="index.php?controller=Maut&action=deleteSaved&tahun=<?= $hasilMaut[0]['tahun'] ?>" 
                                 class="btn btn-outline-danger btn-sm"
                                 onclick="return confirm('Yakin ingin menghapus hasil perhitungan ini dari database?')">
                                <i class="mdi mdi-delete"></i> Hapus dari Database
                              </a>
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