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
                  <h4 class="card-title mb-0">Hasil Perhitungan MAUT - Tahun <?= $result['tahun'] ?></h4>
                  <div class="d-flex flex-wrap gap-2">
                    <a href="index.php?controller=Maut&action=save&tahun=<?= $result['tahun'] ?>" class="btn btn-warning btn-sm">
                      <i class="mdi mdi-content-save"></i> Simpan ke Database
                    </a>
                    <div class="btn-group" role="group">
                      <button type="button" class="btn btn-success btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="mdi mdi-download"></i> Export
                      </button>
                      <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="index.php?controller=Maut&action=exportRankingPdf&tahun=<?= $result['tahun'] ?>">
                          <i class="mdi mdi-file-pdf"></i> Ranking PDF
                        </a></li>
                        <li><a class="dropdown-item" href="index.php?controller=Maut&action=exportCalculationExcel&tahun=<?= $result['tahun'] ?>">
                          <i class="mdi mdi-file-excel"></i> Perhitungan Excel (Per Sheet)
                        </a></li>
                        <li><a class="dropdown-item" href="index.php?controller=Maut&action=exportRankingExcel&tahun=<?= $result['tahun'] ?>">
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
                    
                    <!-- Hasil Akhir Ranking -->
                    <div class="row mb-4">
                      <div class="col-lg-12">
                        <div class="card card-rounded">
                          <div class="card-body">
                            <h5 class="card-title">
                              <i class="mdi mdi-trophy me-2"></i>Hasil Ranking Rumah Sakit
                            </h5>
                            <div class="table-responsive">
                              <table class="table table-striped">
                                <thead>
                                  <tr>
                                    <th>Ranking</th>
                                    <th>Rumah Sakit</th>
                                    <th>Skor MAUT</th>
                                    <th>Prioritas</th>
                                    <th>Persentase</th>
                                  </tr>
                                </thead>
                                <tbody>
                                  <?php foreach ($result['final_scores'] as $rsId => $data): ?>
                                  <tr>
                                    <td>
                                      <?php if ($data['rank'] == 1): ?>
                                        <span class="badge badge-warning">
                                          <i class="mdi mdi-trophy"></i> #<?= $data['rank'] ?>
                                        </span>
                                      <?php elseif ($data['rank'] <= 3): ?>
                                        <span class="badge badge-info">#<?= $data['rank'] ?></span>
                                      <?php else: ?>
                                        <span class="badge badge-secondary">#<?= $data['rank'] ?></span>
                                      <?php endif; ?>
                                    </td>
                                    <td>
                                      <div>
                                        <span class="badge badge-primary me-2"><?= htmlspecialchars($data['rs_info']['kode_rs']) ?></span>
                                        <br><strong><?= htmlspecialchars($data['rs_info']['nama_rs']) ?></strong>
                                      </div>
                                    </td>
                                    <td>
                                      <span class="fw-bold text-primary"><?= number_format($data['score'], 2) ?></span>
                                    </td>
                                    <td>
                                      <span class="badge badge-<?= $data['priority_class'] ?>">
                                        <?= $data['priority'] ?>
                                      </span>
                                    </td>
                                    <td>
                                      <div class="progress" style="height: 20px;">
                                        <div class="progress-bar bg-<?= $data['priority_class'] ?>" 
                                             style="width: <?= $data['score'] * 100 ?>%">
                                          <?= number_format($data['score'] * 100, 1) ?>%
                                        </div>
                                      </div>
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

                    <!-- Langkah 1: Matriks Data Asli -->
                    <div class="row mb-4">
                      <div class="col-lg-12">
                        <div class="card card-rounded">
                          <div class="card-body">
                            <h5 class="card-title">
                              <i class="mdi mdi-table me-2"></i>Langkah 1: Matriks Data Asli
                            </h5>
                            <p class="text-muted">Data evaluasi asli sebelum normalisasi</p>
                            <div class="table-responsive">
                              <table class="table table-bordered">
                                <thead class="table-light">
                                  <tr>
                                    <th>Rumah Sakit</th>
                                    <?php foreach ($result['kriteria'] as $kriteria): ?>
                                      <th class="text-center">
                                        <?= htmlspecialchars($kriteria['kode_kriteria']) ?>
                                        <br><small class="text-muted"><?= ucfirst($kriteria['jenis']) ?></small>
                                        <br><small class="text-info">W: <?= number_format($kriteria['bobot'], 2) ?></small>
                                      </th>
                                    <?php endforeach; ?>
                                  </tr>
                                </thead>
                                <tbody>
                                  <?php foreach ($result['final_scores'] as $rsId => $data): ?>
                                  <tr>
                                    <td>
                                      <strong><?= htmlspecialchars($data['rs_info']['nama_rs']) ?></strong>
                                      <br><small class="text-muted"><?= htmlspecialchars($data['rs_info']['kode_rs']) ?></small>
                                    </td>
                                    <?php foreach ($result['kriteria'] as $kriteria): ?>
                                      <td class="text-center">
                                        <span class="fw-bold"><?= number_format($data['original'][$kriteria['id']] ?? 0, 2) ?></span>
                                      </td>
                                    <?php endforeach; ?>
                                  </tr>
                                  <?php endforeach; ?>
                                  <tr class="table-info">
                                    <td><strong>Min Value</strong></td>
                                    <?php foreach ($result['kriteria'] as $kriteria): ?>
                                      <td class="text-center">
                                        <strong><?= number_format($result['min_max_values'][$kriteria['id']]['min'], 2) ?></strong>
                                      </td>
                                    <?php endforeach; ?>
                                  </tr>
                                  <tr class="table-info">
                                    <td><strong>Max Value</strong></td>
                                    <?php foreach ($result['kriteria'] as $kriteria): ?>
                                      <td class="text-center">
                                        <strong><?= number_format($result['min_max_values'][$kriteria['id']]['max'], 2) ?></strong>
                                      </td>
                                    <?php endforeach; ?>
                                  </tr>
                                </tbody>
                              </table>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- Langkah 2: Normalisasi -->
                    <div class="row mb-4">
                      <div class="col-lg-12">
                        <div class="card card-rounded">
                          <div class="card-body">
                            <h5 class="card-title">
                              <i class="mdi mdi-calculator me-2"></i>Langkah 2: Normalisasi Min-Max
                            </h5>
                            <div class="alert alert-info mb-3">
                              <strong>Rumus Normalisasi:</strong><br>
                              • <strong>Benefit:</strong> (Xi - Xmin) / (Xmax - Xmin)<br>
                              • <strong>Cost:</strong> (Xmax - Xi) / (Xmax - Xmin)
                            </div>
                            <div class="table-responsive">
                              <table class="table table-bordered">
                                <thead class="table-light">
                                  <tr>
                                    <th>Rumah Sakit</th>
                                    <?php foreach ($result['kriteria'] as $kriteria): ?>
                                      <th class="text-center">
                                        <?= htmlspecialchars($kriteria['kode_kriteria']) ?>
                                        <br><small class="text-muted">Normalisasi</small>
                                      </th>
                                    <?php endforeach; ?>
                                  </tr>
                                </thead>
                                <tbody>
                                  <?php foreach ($result['final_scores'] as $rsId => $data): ?>
                                  <tr>
                                    <td>
                                      <strong><?= htmlspecialchars($data['rs_info']['nama_rs']) ?></strong>
                                      <br><small class="text-muted"><?= htmlspecialchars($data['rs_info']['kode_rs']) ?></small>
                                    </td>
                                    <?php foreach ($result['kriteria'] as $kriteria): ?>
                                      <td class="text-center">
                                        <span class="fw-bold text-success"><?= number_format($data['normalized'][$kriteria['id']] ?? 0, 2) ?></span>
                                        <br>
                                        <small class="text-muted">
                                          <?php 
                                          $original = $data['original'][$kriteria['id']] ?? 0;
                                          $min = $result['min_max_values'][$kriteria['id']]['min'];
                                          $max = $result['min_max_values'][$kriteria['id']]['max'];
                                          if ($kriteria['jenis'] === 'benefit') {
                                            echo "($original - $min) / (" . ($max - $min) . ")";
                                          } else {
                                            echo "($max - $original) / (" . ($max - $min) . ")";
                                          }
                                          ?>
                                        </small>
                                      </td>
                                    <?php endforeach; ?>
                                  </tr>
                                  <?php endforeach; ?>
                                </tbody>
                              </table>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- Langkah 3: Pembobotan -->
                    <div class="row mb-4">
                      <div class="col-lg-12">
                        <div class="card card-rounded">
                          <div class="card-body">
                            <h5 class="card-title">
                              <i class="mdi mdi-scale-balance me-2"></i>Langkah 3: Aplikasi Bobot Kriteria
                            </h5>
                            <div class="alert alert-info mb-3">
                              <strong>Rumus Pembobotan:</strong> Nilai Ternormalisasi × Bobot Kriteria
                            </div>
                            <div class="table-responsive">
                              <table class="table table-bordered">
                                <thead class="table-light">
                                  <tr>
                                    <th>Rumah Sakit</th>
                                    <?php foreach ($result['kriteria'] as $kriteria): ?>
                                      <th class="text-center">
                                        <?= htmlspecialchars($kriteria['kode_kriteria']) ?>
                                        <br><small class="text-info">× <?= number_format($kriteria['bobot'], 2) ?></small>
                                      </th>
                                    <?php endforeach; ?>
                                    <th class="text-center bg-primary text-white">
                                      <strong>Skor Akhir</strong>
                                      <br><small>Σ Bobot</small>
                                    </th>
                                    <th class="text-center bg-warning text-dark">
                                      <strong>Ranking</strong>
                                    </th>
                                  </tr>
                                </thead>
                                <tbody>
                                  <?php foreach ($result['final_scores'] as $rsId => $data): ?>
                                  <tr>
                                    <td>
                                      <strong><?= htmlspecialchars($data['rs_info']['nama_rs']) ?></strong>
                                      <br><small class="text-muted"><?= htmlspecialchars($data['rs_info']['kode_rs']) ?></small>
                                    </td>
                                    <?php foreach ($result['kriteria'] as $kriteria): ?>
                                      <td class="text-center">
                                        <span class="fw-bold text-primary"><?= number_format($data['weighted'][$kriteria['id']] ?? 0, 2) ?></span>
                                        <br>
                                        <small class="text-muted">
                                          <?= number_format($data['normalized'][$kriteria['id']] ?? 0, 2) ?> × <?= number_format($kriteria['bobot'], 2) ?>
                                        </small>
                                      </td>
                                    <?php endforeach; ?>
                                    <td class="text-center bg-light">
                                      <span class="fw-bold text-primary" style="font-size: 1.1em;">
                                        <?= number_format($data['score'], 2) ?>
                                      </span>
                                      <br>
                                      <span class="badge badge-<?= $data['priority_class'] ?>"><?= $data['priority'] ?></span>
                                    </td>
                                    <td class="text-center">
                                      <?php if ($data['rank'] == 1): ?>
                                        <span class="badge badge-warning" style="font-size: 1em;">
                                          <i class="mdi mdi-trophy"></i> #<?= $data['rank'] ?>
                                        </span>
                                      <?php elseif ($data['rank'] <= 3): ?>
                                        <span class="badge badge-info" style="font-size: 1em;">#<?= $data['rank'] ?></span>
                                      <?php else: ?>
                                        <span class="badge badge-secondary" style="font-size: 1em;">#<?= $data['rank'] ?></span>
                                      <?php endif; ?>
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

                    <!-- Ringkasan Perhitungan -->
                    <div class="row">
                      <div class="col-lg-6">
                        <div class="card card-rounded">
                          <div class="card-body">
                            <h5 class="card-title">
                              <i class="mdi mdi-chart-pie me-2"></i>Distribusi Prioritas
                            </h5>
                            <?php 
                            $priorityCounts = ['Tinggi' => 0, 'Sedang' => 0, 'Rendah' => 0];
                            foreach ($result['final_scores'] as $data) {
                              $priorityCounts[$data['priority']]++;
                            }
                            $total = count($result['final_scores']);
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
                              <i class="mdi mdi-information me-2"></i>Informasi Perhitungan
                            </h5>
                            <div class="mb-3">
                              <div class="d-flex justify-content-between mb-2">
                                <span>Total Rumah Sakit:</span>
                                <span class="fw-bold"><?= count($result['final_scores']) ?></span>
                              </div>
                              <div class="d-flex justify-content-between mb-2">
                                <span>Total Kriteria:</span>
                                <span class="fw-bold"><?= count($result['kriteria']) ?></span>
                              </div>
                              <div class="d-flex justify-content-between mb-2">
                                <span>Skor Tertinggi:</span>
                                <span class="fw-bold text-success"><?= number_format(max(array_column($result['final_scores'], 'score')), 2) ?></span>
                              </div>
                              <div class="d-flex justify-content-between mb-2">
                                <span>Skor Terendah:</span>
                                <span class="fw-bold text-danger"><?= number_format(min(array_column($result['final_scores'], 'score')), 2) ?></span>
                              </div>
                              <div class="d-flex justify-content-between">
                                <span>Rata-rata Skor:</span>
                                <span class="fw-bold text-info"><?= number_format(array_sum(array_column($result['final_scores'], 'score')) / count($result['final_scores']), 2) ?></span>
                              </div>
                            </div>
                            
                            <div class="alert alert-success">
                              <small>
                                <i class="mdi mdi-check-circle me-2"></i>
                                Perhitungan MAUT selesai dengan <?= count($result['final_scores']) ?> rumah sakit yang dievaluasi menggunakan <?= count($result['kriteria']) ?> kriteria.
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