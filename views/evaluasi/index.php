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
                  <h4 class="card-title mb-0">Manajemen Evaluasi</h4>
                  <div>
                    <a href="index.php?controller=Evaluasi&action=create" class="btn btn-primary btn-sm">
                      <i class="mdi mdi-plus"></i> Tambah Evaluasi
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
                                    <p class="mb-0">Total Evaluasi</p>
                                    <h3 class="mb-2"><?= $summary['total_evaluasi'] ?></h3>
                                    <p class="text-success mb-0">Data evaluasi</p>
                                  </div>
                                  <i class="mdi mdi-clipboard-check icon-lg text-primary ms-auto"></i>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="col-lg-3 col-md-6 col-sm-6">
                            <div class="card card-dark-blue">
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
                            <div class="card card-light-blue">
                              <div class="card-body">
                                <div class="d-flex">
                                  <div class="flex-grow-1">
                                    <p class="mb-0">Periode Evaluasi</p>
                                    <h3 class="mb-2"><?= $summary['total_tahun'] ?></h3>
                                    <p class="text-success mb-0">Tahun berbeda</p>
                                  </div>
                                  <i class="mdi mdi-calendar icon-lg text-primary ms-auto"></i>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="col-lg-3 col-md-6 col-sm-6">
                            <div class="card card-light-danger">
                              <div class="card-body">
                                <div class="d-flex">
                                  <div class="flex-grow-1">
                                    <p class="mb-0">Tahun Terakhir</p>
                                    <h3 class="mb-2"><?= $summary['latest_year'] ?: '-' ?></h3>
                                    <p class="text-success mb-0">Data terbaru</p>
                                  </div>
                                  <i class="mdi mdi-clock icon-lg text-primary ms-auto"></i>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-lg-12 d-flex flex-column">
                        <div class="card card-rounded">
                          <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                              <h5 class="card-title mb-0">Daftar Evaluasi</h5>
                              <div class="dropdown">
                                <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" id="filterTahun" data-bs-toggle="dropdown">
                                  <i class="mdi mdi-filter me-1"></i>Filter Tahun
                                </button>
                                <ul class="dropdown-menu">
                                  <li><a class="dropdown-item" href="?controller=Evaluasi&action=index">Semua Tahun</a></li>
                                  <?php foreach ($availableYears as $year): ?>
                                    <li><a class="dropdown-item" href="?controller=Evaluasi&action=index&tahun=<?= $year['tahun'] ?>"><?= $year['tahun'] ?></a></li>
                                  <?php endforeach; ?>
                                </ul>
                              </div>
                            </div>
                            
                            <div class="table-responsive">
                              <table class="table table-striped">
                                <thead>
                                  <tr>
                                    <th>No</th>
                                    <th>Rumah Sakit</th>
                                    <th>Kriteria</th>
                                    <th>Nilai</th>
                                    <th>Tahun</th>
                                    <th>Tanggal Input</th>
                                    <th>Aksi</th>
                                  </tr>
                                </thead>
                                <tbody>
                                  <?php if (!empty($evaluasi)): ?>
                                    <?php 
                                    $no = 1; 
                                    $filterTahun = isset($_GET['tahun']) ? $_GET['tahun'] : null;
                                    $groupedData = [];
                                    
                                    foreach ($evaluasi as $item): 
                                      if ($filterTahun && $item['tahun'] != $filterTahun) continue;
                                      
                                      $key = $item['rs_id'] . '_' . $item['tahun'];
                                      if (!isset($groupedData[$key])) {
                                        $groupedData[$key] = [
                                          'rs_id' => $item['rs_id'],
                                          'rs_name' => $item['nama_rs'],
                                          'kode_rs' => $item['kode_rs'],
                                          'tahun' => $item['tahun'],
                                          'created_at' => $item['created_at'],
                                          'kriteria_count' => 0
                                        ];
                                      }
                                      $groupedData[$key]['kriteria_count']++;
                                    endforeach;
                                    ?>
                                    
                                    <?php foreach ($groupedData as $group): ?>
                                    <tr>
                                      <td><?= $no++ ?></td>
                                      <td>
                                        <div>
                                          <span class="badge badge-primary"><?= htmlspecialchars($group['kode_rs']) ?></span>
                                          <br><small><?= htmlspecialchars($group['rs_name']) ?></small>
                                        </div>
                                      </td>
                                      <td>
                                        <span class="badge badge-info"><?= $group['kriteria_count'] ?> kriteria</span>
                                      </td>
                                      <td>
                                        <a href="index.php?controller=Evaluasi&action=show&rs_id=<?= $group['rs_id'] ?>&tahun=<?= $group['tahun'] ?>" class="btn btn-sm btn-outline-info">
                                          <i class="mdi mdi-eye"></i> Lihat Detail
                                        </a>
                                      </td>
                                      <td><span class="fw-bold"><?= $group['tahun'] ?></span></td>
                                      <td><?= date('d/m/Y H:i', strtotime($group['created_at'])) ?></td>
                                      <td>
                                        <div class="btn-group" role="group">
                                          <a href="index.php?controller=Evaluasi&action=edit&rs_id=<?= $group['rs_id'] ?>&tahun=<?= $group['tahun'] ?>" 
                                             class="btn btn-sm btn-warning">
                                            <i class="mdi mdi-pencil"></i>
                                          </a>
                                          <a href="index.php?controller=Evaluasi&action=delete&rs_id=<?= $group['rs_id'] ?>&tahun=<?= $group['tahun'] ?>" 
                                             class="btn btn-sm btn-danger" 
                                             onclick="return confirm('Yakin ingin menghapus evaluasi ini?')">
                                            <i class="mdi mdi-delete"></i>
                                          </a>
                                        </div>
                                      </td>
                                    </tr>
                                    <?php endforeach; ?>
                                  <?php else: ?>
                                    <tr>
                                      <td colspan="7" class="text-center py-4">
                                        <div class="d-flex flex-column align-items-center">
                                          <i class="mdi mdi-clipboard-check text-muted" style="font-size: 3rem;"></i>
                                          <p class="text-muted mt-2">Belum ada data evaluasi</p>
                                          <a href="index.php?controller=Evaluasi&action=create" class="btn btn-primary btn-sm">
                                            <i class="mdi mdi-plus"></i> Tambah Evaluasi Pertama
                                          </a>
                                        </div>
                                      </td>
                                    </tr>
                                  <?php endif; ?>
                                </tbody>
                              </table>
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