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
                  <h4 class="card-title mb-0">Manajemen Rumah Sakit</h4>
                  <div>
                    <a href="index.php?controller=RumahSakit&action=create" class="btn btn-primary btn-sm">
                      <i class="mdi mdi-plus"></i> Tambah Rumah Sakit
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
                          <div class="col-lg-6 col-md-6 col-sm-6">
                            <div class="card card-tale">
                              <div class="card-body">
                                <div class="d-flex">
                                  <div class="flex-grow-1">
                                    <p class="mb-0">Total Rumah Sakit</p>
                                    <h3 class="mb-2"><?= $summary['total_rumah_sakit'] ?></h3>
                                    <p class="text-success mb-0">Rumah sakit terdaftar</p>
                                  </div>
                                  <i class="mdi mdi-hospital-building icon-lg text-primary ms-auto"></i>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="col-lg-6 col-md-6 col-sm-6">
                            <div class="card card-dark-blue">
                              <div class="card-body">
                                <div class="d-flex">
                                  <div class="flex-grow-1">
                                    <p class="mb-0">Status Sistem</p>
                                    <h3 class="mb-2">Aktif</h3>
                                    <p class="text-success mb-0">Sistem berjalan normal</p>
                                  </div>
                                  <i class="mdi mdi-check-circle icon-lg text-primary ms-auto"></i>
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
                            <h5 class="card-title">Daftar Rumah Sakit</h5>
                            <div class="table-responsive">
                              <table class="table table-striped">
                                <thead>
                                  <tr>
                                    <th>No</th>
                                    <th>Kode RS</th>
                                    <th>Nama Rumah Sakit</th>
                                    <th>Alamat</th>
                                    <th>Tanggal Dibuat</th>
                                    <th>Aksi</th>
                                  </tr>
                                </thead>
                                <tbody>
                                  <?php if (!empty($rumahSakit)): ?>
                                    <?php $no = 1; foreach ($rumahSakit as $item): ?>
                                    <tr>
                                      <td><?= $no++ ?></td>
                                      <td>
                                        <span class="badge badge-primary"><?= htmlspecialchars($item['kode_rs']) ?></span>
                                      </td>
                                      <td><?= htmlspecialchars($item['nama_rs']) ?></td>
                                      <td>
                                        <?= !empty($item['alamat']) ? htmlspecialchars($item['alamat']) : '<span class="text-muted">-</span>' ?>
                                      </td>
                                      <td><?= date('d/m/Y H:i', strtotime($item['created_at'])) ?></td>
                                      <td>
                                        <div class="btn-group" role="group">
                                          <a href="index.php?controller=RumahSakit&action=edit&id=<?= $item['id'] ?>" 
                                             class="btn btn-sm btn-warning">
                                            <i class="mdi mdi-pencil"></i>
                                          </a>
                                          <a href="index.php?controller=RumahSakit&action=delete&id=<?= $item['id'] ?>" 
                                             class="btn btn-sm btn-danger" 
                                             onclick="return confirm('Yakin ingin menghapus rumah sakit ini?')">
                                            <i class="mdi mdi-delete"></i>
                                          </a>
                                        </div>
                                      </td>
                                    </tr>
                                    <?php endforeach; ?>
                                  <?php else: ?>
                                    <tr>
                                      <td colspan="6" class="text-center py-4">
                                        <div class="d-flex flex-column align-items-center">
                                          <i class="mdi mdi-hospital-building text-muted" style="font-size: 3rem;"></i>
                                          <p class="text-muted mt-2">Belum ada data rumah sakit</p>
                                          <a href="index.php?controller=RumahSakit&action=create" class="btn btn-primary btn-sm">
                                            <i class="mdi mdi-plus"></i> Tambah Rumah Sakit Pertama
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