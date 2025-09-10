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
                  <h4 class="card-title mb-0">Perhitungan MAUT (Multi-Attribute Utility Theory)</h4>
                  <div>
                    <a href="index.php?controller=Maut&action=compare" class="btn btn-info btn-sm">
                      <i class="mdi mdi-chart-line"></i> Perbandingan Tahun
                    </a>
                  </div>
                </div>
                
                <?php if (isset($_GET['success'])): ?>
                  <div class="alert alert-success mt-3">
                    <i class="mdi mdi-check-circle me-2"></i><?= htmlspecialchars($_GET['success']) ?>
                  </div>
                <?php endif; ?>
                
                <?php if (isset($_GET['error'])): ?>
                  <div class="alert alert-danger mt-3">
                    <i class="mdi mdi-alert-circle me-2"></i><?= htmlspecialchars($_GET['error']) ?>
                  </div>
                <?php endif; ?>

                <div class="tab-content tab-content-basic">
                  <div class="tab-pane fade show active">
                    
                    <div class="row">
                      <div class="col-lg-12 d-flex flex-column">
                        <div class="row flex-grow mb-3">
                          <div class="col-lg-3 col-md-6 col-sm-6">
                            <div class="card card-tale">
                              <div class="card-body">
                                <div class="d-flex">
                                  <div class="flex-grow-1">
                                    <p class="mb-0">Total Perhitungan</p>
                                    <h3 class="mb-2"><?= $summary['total_calculations'] ?></h3>
                                    <p class="text-success mb-0">Tahun tersedia</p>
                                  </div>
                                  <i class="mdi mdi-calculator icon-lg text-primary ms-auto"></i>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="col-lg-3 col-md-6 col-sm-6">
                            <div class="card card-dark-blue">
                              <div class="card-body">
                                <div class="d-flex">
                                  <div class="flex-grow-1">
                                    <p class="mb-0">Tahun Terakhir</p>
                                    <h3 class="mb-2"><?= $summary['latest_year'] ?: '-' ?></h3>
                                    <p class="text-success mb-0">Data terbaru</p>
                                  </div>
                                  <i class="mdi mdi-calendar-clock icon-lg text-primary ms-auto"></i>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="col-lg-3 col-md-6 col-sm-6">
                            <div class="card card-light-blue">
                              <div class="card-body">
                                <div class="d-flex">
                                  <div class="flex-grow-1">
                                    <p class="mb-0">RS Terevaluasi</p>
                                    <h3 class="mb-2"><?= $summary['total_rs_evaluated'] ?></h3>
                                    <p class="text-success mb-0">Rumah sakit</p>
                                  </div>
                                  <i class="mdi mdi-hospital-building icon-lg text-primary ms-auto"></i>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="col-lg-3 col-md-6 col-sm-6">
                            <div class="card card-light-danger">
                              <div class="card-body">
                                <div class="d-flex">
                                  <div class="flex-grow-1">
                                    <p class="mb-0">Kriteria Aktif</p>
                                    <h3 class="mb-2"><?= $summary['total_kriteria_used'] ?></h3>
                                    <p class="text-success mb-0">Kriteria evaluasi</p>
                                  </div>
                                  <i class="mdi mdi-clipboard-list icon-lg text-primary ms-auto"></i>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-lg-8">
                        <div class="card card-rounded">
                          <div class="card-body">
                            <h5 class="card-title">Daftar Perhitungan MAUT</h5>
                            <div class="table-responsive">
                              <table class="table table-striped">
                                <thead>
                                  <tr>
                                    <th>Tahun</th>
                                    <th>Rumah Sakit</th>
                                    <th>Kriteria</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                  </tr>
                                </thead>
                                <tbody>
                                  <?php if (!empty($calculations)): ?>
                                    <?php foreach ($calculations as $calc): ?>
                                    <tr>
                                      <td>
                                        <span class="fw-bold text-primary"><?= $calc['tahun'] ?></span>
                                        <?php if ($calc['is_saved']): ?>
                                          <br><small class="badge badge-success">Tersimpan</small>
                                        <?php endif; ?>
                                      </td>
                                      <td>
                                        <span class="badge badge-info"><?= $calc['total_rs'] ?> RS</span>
                                      </td>
                                      <td>
                                        <span class="badge badge-secondary"><?= $calc['total_kriteria'] ?> Kriteria</span>
                                      </td>
                                      <td>
                                        <?php if ($calc['can_calculate']): ?>
                                          <span class="badge badge-success">
                                            <i class="mdi mdi-check-circle me-1"></i>Valid
                                          </span>
                                        <?php else: ?>
                                          <div>
                                            <span class="badge badge-danger">
                                              <i class="mdi mdi-alert-circle me-1"></i>Tidak Valid
                                            </span>
                                            <br>
                                            <small class="text-muted">
                                              <?php if (!$calc['validation']['bobot_balanced']): ?>
                                                Bobot: <?= number_format($calc['validation']['total_bobot'], 2) ?> 
                                                <br>
                                              <?php endif; ?>
                                              <?php if (!$calc['validation']['evaluasi_complete']): ?>
                                                Data: <?= $calc['validation']['actual_evaluasi'] ?>/<?= $calc['validation']['expected_evaluasi'] ?>
                                              <?php endif; ?>
                                            </small>
                                          </div>
                                        <?php endif; ?>
                                      </td>
                                      <td>
                                        <?php if ($calc['can_calculate']): ?>
                                          <div class="btn-group" role="group">
                                            <a href="index.php?controller=Maut&action=detail&tahun=<?= $calc['tahun'] ?>" 
                                               class="btn btn-sm btn-primary">
                                              <i class="mdi mdi-calculator"></i> Hitung
                                            </a>
                                            <?php if (!$calc['is_saved']): ?>
                                              <a href="index.php?controller=Maut&action=save&tahun=<?= $calc['tahun'] ?>" 
                                                 class="btn btn-sm btn-warning">
                                                <i class="mdi mdi-content-save"></i> Simpan
                                              </a>
                                            <?php else: ?>
                                              <a href="index.php?controller=Maut&action=showSaved&tahun=<?= $calc['tahun'] ?>" 
                                                 class="btn btn-sm btn-info">
                                                <i class="mdi mdi-eye"></i> Lihat
                                              </a>
                                              <a href="index.php?controller=Maut&action=deleteSaved&tahun=<?= $calc['tahun'] ?>" 
                                                 class="btn btn-sm btn-danger"
                                                 onclick="return confirm('Yakin ingin menghapus hasil perhitungan?')">
                                                <i class="mdi mdi-delete"></i>
                                              </a>
                                            <?php endif; ?>
                                            <a href="index.php?controller=Maut&action=export&tahun=<?= $calc['tahun'] ?>" 
                                               class="btn btn-sm btn-success">
                                              <i class="mdi mdi-download"></i> JSON
                                            </a>
                                          </div>
                                        <?php else: ?>
                                          <span class="text-muted">
                                            <i class="mdi mdi-lock"></i> Tidak dapat dihitung
                                          </span>
                                        <?php endif; ?>
                                      </td>
                                    </tr>
                                    <?php endforeach; ?>
                                  <?php else: ?>
                                    <tr>
                                      <td colspan="5" class="text-center py-4">
                                        <div class="d-flex flex-column align-items-center">
                                          <i class="mdi mdi-calculator text-muted" style="font-size: 3rem;"></i>
                                          <p class="text-muted mt-2">Belum ada data evaluasi untuk perhitungan MAUT</p>
                                          <a href="index.php?controller=Evaluasi&action=create" class="btn btn-primary btn-sm">
                                            <i class="mdi mdi-plus"></i> Tambah Data Evaluasi
                                          </a>
                                        </div>
                                      </td>
                                    </tr>
                                  <?php endif; ?>
                                </tbody>
                              </table>
                            </div>
                            
                            <?php if (!empty($savedResults)): ?>
                            <div class="mt-4">
                              <h6 class="mb-3">Riwayat Perhitungan Tersimpan</h6>
                              <div class="table-responsive">
                                <table class="table table-sm">
                                  <thead>
                                    <tr>
                                      <th>Tahun</th>
                                      <th>Tanggal Hitung</th>
                                      <th>Total RS</th>
                                      <th>Skor Min-Max</th>
                                      <th>Rata-rata</th>
                                      <th>Aksi</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    <?php foreach ($savedResults as $saved): ?>
                                    <tr>
                                      <td><span class="fw-bold"><?= $saved['tahun'] ?></span></td>
                                      <td><?= date('d/m/Y', strtotime($saved['tanggal_hitung'])) ?></td>
                                      <td><?= $saved['total_rs'] ?> RS</td>
                                      <td>
                                        <small>
                                          <?= number_format($saved['min_score'], 3) ?> - <?= number_format($saved['max_score'], 3) ?>
                                        </small>
                                      </td>
                                      <td><?= number_format($saved['avg_score'], 3) ?></td>
                                      <td>
                                        <a href="index.php?controller=Maut&action=showSaved&tahun=<?= $saved['tahun'] ?>" 
                                           class="btn btn-xs btn-outline-primary">
                                          <i class="mdi mdi-eye"></i>
                                        </a>
                                      </td>
                                    </tr>
                                    <?php endforeach; ?>
                                  </tbody>
                                </table>
                              </div>
                            </div>
                            <?php endif; ?>
                          </div>
                        </div>
                      </div>
                      
                      <div class="col-lg-4">
                        <div class="card card-rounded">
                          <div class="card-body">
                            <h5 class="card-title">
                              <i class="mdi mdi-information me-2"></i>Tentang MAUT
                            </h5>
                            
                            <p class="text-muted mb-3">
                              Multi-Attribute Utility Theory (MAUT) adalah metode pengambilan keputusan yang menggunakan fungsi utilitas untuk mengevaluasi alternatif berdasarkan multiple kriteria.
                            </p>
                            
                            <h6 class="mb-3">Langkah Perhitungan:</h6>
                            <ol class="list-unstyled">
                              <li class="mb-2">
                                <span class="badge badge-primary me-2">1</span>
                                <small>Normalisasi nilai menggunakan Min-Max</small>
                              </li>
                              <li class="mb-2">
                                <span class="badge badge-primary me-2">2</span>
                                <small>Aplikasi bobot kriteria</small>
                              </li>
                              <li class="mb-2">
                                <span class="badge badge-primary me-2">3</span>
                                <small>Kalkulasi skor akhir</small>
                              </li>
                              <li class="mb-2">
                                <span class="badge badge-primary me-2">4</span>
                                <small>Ranking berdasarkan skor</small>
                              </li>
                            </ol>
                            
                            <hr>
                            
                            <h6 class="mb-3">Kategori Prioritas:</h6>
                            <div class="mb-2">
                              <span class="badge badge-success me-2">Tinggi</span>
                              <small>0.67 - 1.0</small>
                            </div>
                            <div class="mb-2">
                              <span class="badge badge-warning me-2">Sedang</span>
                              <small>0.33 - 0.66</small>
                            </div>
                            <div class="mb-2">
                              <span class="badge badge-danger me-2">Rendah</span>
                              <small>0.0 - 0.32</small>
                            </div>
                            
                            <div class="alert alert-info mt-3">
                              <small>
                                <i class="mdi mdi-lightbulb me-2"></i>
                                Pastikan semua kriteria memiliki bobot total = 1.0 dan data evaluasi lengkap untuk semua RS.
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