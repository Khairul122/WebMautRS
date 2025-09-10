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
                  <h4 class="card-title mb-0">Dashboard Sistem Evaluasi Rumah Sakit</h4>
                  <div>
                    <small class="text-muted">Selamat datang, <?= htmlspecialchars($_SESSION['nama_lengkap']) ?></small>
                  </div>
                </div>

                <div class="tab-content tab-content-basic">
                  <div class="tab-pane fade show active">
                    
                    <div class="row">
                      <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
                        <div class="card">
                          <div class="card-body">
                            <div class="row">
                              <div class="col-9">
                                <div class="d-flex align-items-center align-self-start">
                                  <h3 class="mb-0"><?= $stats['total_rumah_sakit'] ?></h3>
                                </div>
                              </div>
                              <div class="col-3">
                                <div class="icon icon-box-success">
                                  <span class="mdi mdi-hospital-building icon-item"></span>
                                </div>
                              </div>
                            </div>
                            <h6 class="text-muted font-weight-normal">Total Rumah Sakit</h6>
                          </div>
                        </div>
                      </div>
                      
                      <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
                        <div class="card">
                          <div class="card-body">
                            <div class="row">
                              <div class="col-9">
                                <div class="d-flex align-items-center align-self-start">
                                  <h3 class="mb-0"><?= $stats['total_kriteria'] ?></h3>
                                </div>
                              </div>
                              <div class="col-3">
                                <div class="icon icon-box-primary">
                                  <span class="mdi mdi-format-list-bulleted icon-item"></span>
                                </div>
                              </div>
                            </div>
                            <h6 class="text-muted font-weight-normal">Total Kriteria</h6>
                          </div>
                        </div>
                      </div>
                      
                      <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
                        <div class="card">
                          <div class="card-body">
                            <div class="row">
                              <div class="col-9">
                                <div class="d-flex align-items-center align-self-start">
                                  <h3 class="mb-0"><?= $stats['total_evaluasi'] ?></h3>
                                </div>
                              </div>
                              <div class="col-3">
                                <div class="icon icon-box-warning">
                                  <span class="mdi mdi-clipboard-check icon-item"></span>
                                </div>
                              </div>
                            </div>
                            <h6 class="text-muted font-weight-normal">Total Evaluasi</h6>
                          </div>
                        </div>
                      </div>
                      
                      <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
                        <div class="card">
                          <div class="card-body">
                            <div class="row">
                              <div class="col-9">
                                <div class="d-flex align-items-center align-self-start">
                                  <h3 class="mb-0"><?= $stats['total_hasil_maut'] ?></h3>
                                </div>
                              </div>
                              <div class="col-3">
                                <div class="icon icon-box-danger">
                                  <span class="mdi mdi-calculator icon-item"></span>
                                </div>
                              </div>
                            </div>
                            <h6 class="text-muted font-weight-normal">Hasil MAUT Tersimpan</h6>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-md-6 grid-margin stretch-card">
                        <div class="card">
                          <div class="card-body">
                            <h4 class="card-title">
                              <i class="mdi mdi-trophy me-2"></i>Top 5 Rumah Sakit Terbaik
                            </h4>
                            <?php if (!empty($stats['top_rumah_sakit'])): ?>
                              <p class="text-muted">Tahun Terbaru: <?= $stats['top_rumah_sakit'][0]['tahun'] ?></p>
                              <div class="table-responsive">
                                <table class="table table-striped">
                                  <thead>
                                    <tr>
                                      <th>Rank</th>
                                      <th>Rumah Sakit</th>
                                      <th>Nilai</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    <?php foreach ($stats['top_rumah_sakit'] as $rs): ?>
                                    <tr>
                                      <td>
                                        <?php if ($rs['ranking'] == 1): ?>
                                          <span class="badge badge-warning"><i class="mdi mdi-trophy"></i> #<?= $rs['ranking'] ?></span>
                                        <?php elseif ($rs['ranking'] <= 3): ?>
                                          <span class="badge badge-info">#<?= $rs['ranking'] ?></span>
                                        <?php else: ?>
                                          <span class="badge badge-secondary">#<?= $rs['ranking'] ?></span>
                                        <?php endif; ?>
                                      </td>
                                      <td>
                                        <div>
                                          <span class="badge badge-primary me-1"><?= htmlspecialchars($rs['kode_rs']) ?></span>
                                          <br><small><?= htmlspecialchars($rs['nama_rs']) ?></small>
                                        </div>
                                      </td>
                                      <td>
                                        <span class="fw-bold text-success"><?= number_format($rs['nilai_utilitas'], 4) ?></span>
                                      </td>
                                    </tr>
                                    <?php endforeach; ?>
                                  </tbody>
                                </table>
                              </div>
                            <?php else: ?>
                              <div class="text-center py-4">
                                <i class="mdi mdi-trophy text-muted" style="font-size: 48px;"></i>
                                <p class="text-muted mt-2">Belum ada hasil perhitungan MAUT</p>
                                <a href="index.php?controller=Maut&action=index" class="btn btn-primary btn-sm">
                                  <i class="mdi mdi-calculator"></i> Mulai Perhitungan
                                </a>
                              </div>
                            <?php endif; ?>
                          </div>
                        </div>
                      </div>

                      <div class="col-md-6 grid-margin stretch-card">
                        <div class="card">
                          <div class="card-body">
                            <h4 class="card-title">
                              <i class="mdi mdi-chart-pie me-2"></i>Distribusi Kriteria
                            </h4>
                            <?php if (!empty($stats['kriteria_distribution'])): ?>
                              <div class="mt-3">
                                <?php 
                                $totalKriteria = array_sum(array_column($stats['kriteria_distribution'], 'total'));
                                foreach ($stats['kriteria_distribution'] as $dist): 
                                  $percentage = $totalKriteria > 0 ? ($dist['total'] / $totalKriteria) * 100 : 0;
                                  $badgeClass = $dist['jenis'] === 'benefit' ? 'success' : 'warning';
                                ?>
                                <div class="mb-3">
                                  <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span>
                                      <span class="badge badge-<?= $badgeClass ?> me-2"><?= ucfirst($dist['jenis']) ?></span>
                                      <?= $dist['total'] ?> kriteria
                                    </span>
                                    <span><?= number_format($percentage, 1) ?>%</span>
                                  </div>
                                  <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-<?= $badgeClass ?>" style="width: <?= $percentage ?>%"></div>
                                  </div>
                                </div>
                                <?php endforeach; ?>
                              </div>
                            <?php else: ?>
                              <div class="text-center py-4">
                                <i class="mdi mdi-chart-pie text-muted" style="font-size: 48px;"></i>
                                <p class="text-muted mt-2">Belum ada data kriteria</p>
                              </div>
                            <?php endif; ?>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-lg-8 grid-margin stretch-card">
                        <div class="card">
                          <div class="card-body">
                            <h4 class="card-title">
                              <i class="mdi mdi-clipboard-list me-2"></i>Aktivitas Evaluasi Terbaru
                            </h4>
                            <?php if (!empty($stats['recent_evaluasi'])): ?>
                              <div class="table-responsive">
                                <table class="table table-hover">
                                  <thead>
                                    <tr>
                                      <th>Tanggal</th>
                                      <th>Rumah Sakit</th>
                                      <th>Kriteria</th>
                                      <th>Nilai</th>
                                      <th>Tahun</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    <?php foreach ($stats['recent_evaluasi'] as $evaluasi): ?>
                                    <tr>
                                      <td>
                                        <small><?= date('d/m/Y', strtotime($evaluasi['created_at'])) ?></small>
                                      </td>
                                      <td>
                                        <div>
                                          <span class="badge badge-primary me-1"><?= htmlspecialchars($evaluasi['kode_rs']) ?></span>
                                          <br><small><?= htmlspecialchars($evaluasi['nama_rs']) ?></small>
                                        </div>
                                      </td>
                                      <td><?= htmlspecialchars($evaluasi['nama_kriteria']) ?></td>
                                      <td>
                                        <span class="fw-bold"><?= number_format($evaluasi['nilai'], 2) ?></span>
                                      </td>
                                      <td>
                                        <span class="badge badge-info"><?= $evaluasi['tahun'] ?></span>
                                      </td>
                                    </tr>
                                    <?php endforeach; ?>
                                  </tbody>
                                </table>
                              </div>
                              <div class="mt-3 text-center">
                                <a href="index.php?controller=Evaluasi&action=index" class="btn btn-outline-primary btn-sm">
                                  <i class="mdi mdi-eye"></i> Lihat Semua Evaluasi
                                </a>
                              </div>
                            <?php else: ?>
                              <div class="text-center py-4">
                                <i class="mdi mdi-clipboard-list text-muted" style="font-size: 48px;"></i>
                                <p class="text-muted mt-2">Belum ada data evaluasi</p>
                                <a href="index.php?controller=Evaluasi&action=index" class="btn btn-primary btn-sm">
                                  <i class="mdi mdi-plus"></i> Tambah Evaluasi
                                </a>
                              </div>
                            <?php endif; ?>
                          </div>
                        </div>
                      </div>

                      <div class="col-lg-4 grid-margin stretch-card">
                        <div class="card">
                          <div class="card-body">
                            <h4 class="card-title">
                              <i class="mdi mdi-chart-bar me-2"></i>Status Kelengkapan Data
                            </h4>
                            <?php if (!empty($validationData)): ?>
                              <div class="mt-3">
                                <?php foreach ($validationData as $tahun => $validation): ?>
                                <div class="mb-3">
                                  <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="fw-bold">Tahun <?= $tahun ?></span>
                                    <span class="badge badge-<?= $validation['is_complete'] ? 'success' : 'warning' ?>">
                                      <?= number_format($validation['completion_percentage'], 1) ?>%
                                    </span>
                                  </div>
                                  <div class="progress mb-2" style="height: 6px;">
                                    <div class="progress-bar bg-<?= $validation['is_complete'] ? 'success' : 'warning' ?>" 
                                         style="width: <?= $validation['completion_percentage'] ?>%"></div>
                                  </div>
                                  <small class="text-muted">
                                    <?= $validation['evaluasi_count'] ?>/<?= $validation['expected_count'] ?> evaluasi
                                    (<?= $validation['rumah_sakit_count'] ?> RS × <?= $validation['kriteria_count'] ?> kriteria)
                                  </small>
                                </div>
                                <?php endforeach; ?>
                              </div>
                            <?php else: ?>
                              <div class="text-center py-4">
                                <i class="mdi mdi-chart-bar text-muted" style="font-size: 48px;"></i>
                                <p class="text-muted mt-2">Belum ada data untuk dievaluasi</p>
                              </div>
                            <?php endif; ?>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-lg-12 grid-margin stretch-card">
                        <div class="card">
                          <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                              <h4 class="card-title">
                                <i class="mdi mdi-calendar me-2"></i>Statistik Evaluasi Per Tahun
                              </h4>
                              <div class="btn-group">
                                <a href="index.php?controller=Dashboard&action=exportData&format=excel" class="btn btn-success btn-sm">
                                  <i class="mdi mdi-file-excel"></i> Export Excel
                                </a>
                                <a href="index.php?controller=Dashboard&action=exportData&format=pdf" class="btn btn-danger btn-sm">
                                  <i class="mdi mdi-file-pdf"></i> Export PDF
                                </a>
                              </div>
                            </div>
                            
                            <?php if (!empty($stats['evaluasi_by_year'])): ?>
                              <div class="table-responsive">
                                <table class="table table-striped">
                                  <thead>
                                    <tr>
                                      <th>Tahun</th>
                                      <th class="text-center">Total Evaluasi</th>
                                      <th class="text-center">Rumah Sakit</th>
                                      <th class="text-center">Kriteria</th>
                                      <th class="text-center">Status</th>
                                      <th class="text-center">Aksi</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    <?php foreach ($stats['evaluasi_by_year'] as $data): ?>
                                    <tr>
                                      <td>
                                        <span class="fw-bold"><?= $data['tahun'] ?></span>
                                      </td>
                                      <td class="text-center">
                                        <span class="badge badge-primary"><?= $data['total_evaluasi'] ?></span>
                                      </td>
                                      <td class="text-center">
                                        <span class="badge badge-success"><?= $data['total_rs'] ?></span>
                                      </td>
                                      <td class="text-center">
                                        <span class="badge badge-warning"><?= $data['total_kriteria'] ?></span>
                                      </td>
                                      <td class="text-center">
                                        <?php 
                                        $expected = $data['total_rs'] * $data['total_kriteria'];
                                        $isComplete = $data['total_evaluasi'] == $expected;
                                        ?>
                                        <span class="badge badge-<?= $isComplete ? 'success' : 'warning' ?>">
                                          <?= $isComplete ? 'Lengkap' : 'Belum Lengkap' ?>
                                        </span>
                                      </td>
                                      <td class="text-center">
                                        <div class="btn-group">
                                          <a href="index.php?controller=Maut&action=detail&tahun=<?= $data['tahun'] ?>" 
                                             class="btn btn-outline-primary btn-sm">
                                            <i class="mdi mdi-calculator"></i>
                                          </a>
                                          <a href="index.php?controller=Evaluasi&action=index&tahun=<?= $data['tahun'] ?>" 
                                             class="btn btn-outline-secondary btn-sm">
                                            <i class="mdi mdi-eye"></i>
                                          </a>
                                        </div>
                                      </td>
                                    </tr>
                                    <?php endforeach; ?>
                                  </tbody>
                                </table>
                              </div>
                            <?php else: ?>
                              <div class="text-center py-5">
                                <i class="mdi mdi-calendar text-muted" style="font-size: 64px;"></i>
                                <h5 class="text-muted mt-3">Belum Ada Data Evaluasi</h5>
                                <p class="text-muted">Mulai dengan menambahkan data rumah sakit dan kriteria evaluasi</p>
                                <div class="mt-3">
                                  <a href="index.php?controller=RumahSakit&action=index" class="btn btn-primary me-2">
                                    <i class="mdi mdi-hospital-building"></i> Kelola Rumah Sakit
                                  </a>
                                  <a href="index.php?controller=Kriteria&action=index" class="btn btn-success">
                                    <i class="mdi mdi-format-list-bulleted"></i> Kelola Kriteria
                                  </a>
                                </div>
                              </div>
                            <?php endif; ?>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-lg-6 grid-margin stretch-card">
                        <div class="card">
                          <div class="card-body">
                            <h4 class="card-title">
                              <i class="mdi mdi-information me-2"></i>Informasi Sistem
                            </h4>
                            <div class="table-responsive">
                              <table class="table table-borderless">
                                <tbody>
                                  <tr>
                                    <td class="text-muted">Nama Sistem:</td>
                                    <td class="fw-bold"><?= $systemInfo['system_name'] ?></td>
                                  </tr>
                                  <tr>
                                    <td class="text-muted">Versi:</td>
                                    <td class="fw-bold"><?= $systemInfo['version'] ?></td>
                                  </tr>
                                  <tr>
                                    <td class="text-muted">PHP Version:</td>
                                    <td class="fw-bold"><?= $systemInfo['php_version'] ?></td>
                                  </tr>
                                  <tr>
                                    <td class="text-muted">Status Server:</td>
                                    <td>
                                      <span class="badge badge-success">
                                        <i class="mdi mdi-check-circle"></i> <?= $systemInfo['server_status'] ?>
                                      </span>
                                    </td>
                                  </tr>
                                  <tr>
                                    <td class="text-muted">Waktu Sistem:</td>
                                    <td class="fw-bold"><?= date('d/m/Y H:i:s', strtotime($systemInfo['current_time'])) ?></td>
                                  </tr>
                                  <tr>
                                    <td class="text-muted">Backup Terakhir:</td>
                                    <td class="fw-bold"><?= date('d/m/Y', strtotime($systemInfo['last_backup'])) ?></td>
                                  </tr>
                                </tbody>
                              </table>
                            </div>
                          </div>
                        </div>
                      </div>

                      <div class="col-lg-6 grid-margin stretch-card">
                        <div class="card">
                          <div class="card-body">
                            <h4 class="card-title">
                              <i class="mdi mdi-speedometer me-2"></i>Quick Actions
                            </h4>
                            <div class="mt-3">
                              <div class="row">
                                <div class="col-6 mb-3">
                                  <a href="index.php?controller=RumahSakit&action=create" class="btn btn-outline-primary w-100">
                                    <i class="mdi mdi-plus"></i><br>Tambah RS
                                  </a>
                                </div>
                                <div class="col-6 mb-3">
                                  <a href="index.php?controller=Kriteria&action=create" class="btn btn-outline-success w-100">
                                    <i class="mdi mdi-plus"></i><br>Tambah Kriteria
                                  </a>
                                </div>
                                <div class="col-6 mb-3">
                                  <a href="index.php?controller=Evaluasi&action=create" class="btn btn-outline-warning w-100">
                                    <i class="mdi mdi-clipboard-plus"></i><br>Input Evaluasi
                                  </a>
                                </div>
                                <div class="col-6 mb-3">
                                  <a href="index.php?controller=Maut&action=index" class="btn btn-outline-danger w-100">
                                    <i class="mdi mdi-calculator"></i><br>Hitung MAUT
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
    </div>
  </div>
  <?php include 'template/script.php'; ?>
</body>

</html>