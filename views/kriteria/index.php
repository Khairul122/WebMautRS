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
                  <h4 class="card-title mb-0">Manajemen Kriteria</h4>
                  <div>
                    <a href="index.php?controller=Kriteria&action=create" class="btn btn-primary btn-sm">
                      <i class="mdi mdi-plus"></i> Tambah Kriteria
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
                                    <p class="mb-0">Total Kriteria</p>
                                    <h3 class="mb-2"><?= $summary['total_kriteria'] ?></h3>
                                    <p class="text-success mb-0">Kriteria aktif</p>
                                  </div>
                                  <i class="mdi mdi-clipboard-list icon-lg text-primary ms-auto"></i>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="col-lg-3 col-md-6 col-sm-6">
                            <div class="card card-dark-blue">
                              <div class="card-body">
                                <div class="d-flex">
                                  <div class="flex-grow-1">
                                    <p class="mb-0">Benefit</p>
                                    <h3 class="mb-2"><?= $summary['total_benefit'] ?></h3>
                                    <p class="text-success mb-0">Kriteria benefit</p>
                                  </div>
                                  <i class="mdi mdi-trending-up icon-lg text-primary ms-auto"></i>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="col-lg-3 col-md-6 col-sm-6">
                            <div class="card card-light-blue">
                              <div class="card-body">
                                <div class="d-flex">
                                  <div class="flex-grow-1">
                                    <p class="mb-0">Cost</p>
                                    <h3 class="mb-2"><?= $summary['total_cost'] ?></h3>
                                    <p class="text-success mb-0">Kriteria cost</p>
                                  </div>
                                  <i class="mdi mdi-trending-down icon-lg text-primary ms-auto"></i>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="col-lg-3 col-md-6 col-sm-6">
                            <div class="card card-light-danger">
                              <div class="card-body">
                                <div class="d-flex">
                                  <div class="flex-grow-1">
                                    <p class="mb-0">Total Bobot</p>
                                    <h3 class="mb-2"><?= number_format($summary['total_bobot'], 2) ?></h3>
                                    <p class="text-<?= $summary['total_bobot'] == 1.0 ? 'success' : 'warning' ?> mb-0">
                                      <?= $summary['total_bobot'] == 1.0 ? 'Seimbang' : 'Belum seimbang' ?>
                                    </p>
                                  </div>
                                  <i class="mdi mdi-scale-balance icon-lg text-primary ms-auto"></i>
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
                            <h5 class="card-title">Daftar Kriteria</h5>
                            <div class="table-responsive">
                              <table class="table table-striped">
                                <thead>
                                  <tr>
                                    <th>No</th>
                                    <th>Kode</th>
                                    <th>Nama Kriteria</th>
                                    <th>Bobot</th>
                                    <th>Jenis</th>
                                    <th>Tanggal Dibuat</th>
                                    <th>Aksi</th>
                                  </tr>
                                </thead>
                                <tbody>
                                  <?php if (!empty($kriteria)): ?>
                                    <?php $no = 1; foreach ($kriteria as $item): ?>
                                    <tr>
                                      <td><?= $no++ ?></td>
                                      <td>
                                        <span class="badge badge-primary"><?= htmlspecialchars($item['kode_kriteria']) ?></span>
                                      </td>
                                      <td><?= htmlspecialchars($item['nama_kriteria']) ?></td>
                                      <td>
                                        <span class="fw-bold"><?= number_format($item['bobot'], 2) ?></span>
                                        <small class="text-muted">(<?= number_format($item['bobot'] * 100, 0) ?>%)</small>
                                      </td>
                                      <td>
                                        <?php if ($item['jenis'] === 'benefit'): ?>
                                          <span class="badge badge-success">Benefit</span>
                                        <?php else: ?>
                                          <span class="badge badge-warning">Cost</span>
                                        <?php endif; ?>
                                      </td>
                                      <td><?= date('d/m/Y H:i', strtotime($item['created_at'])) ?></td>
                                      <td>
                                        <div class="btn-group" role="group">
                                          <a href="index.php?controller=Kriteria&action=edit&id=<?= $item['id'] ?>" 
                                             class="btn btn-sm btn-warning">
                                            <i class="mdi mdi-pencil"></i>
                                          </a>
                                          <a href="index.php?controller=Kriteria&action=delete&id=<?= $item['id'] ?>" 
                                             class="btn btn-sm btn-danger" 
                                             onclick="return confirm('Yakin ingin menghapus kriteria ini?')">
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
                                          <i class="mdi mdi-clipboard-list text-muted" style="font-size: 3rem;"></i>
                                          <p class="text-muted mt-2">Belum ada data kriteria</p>
                                          <a href="index.php?controller=Kriteria&action=create" class="btn btn-primary btn-sm">
                                            <i class="mdi mdi-plus"></i> Tambah Kriteria Pertama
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