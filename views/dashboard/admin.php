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
                  <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item">
                      <a class="nav-link active ps-0">Dashboard Admin</a>
                    </li>
                  </ul>
                </div>
                <div class="tab-content tab-content-basic">
                  <div class="tab-pane fade show active">
                    
                    <div class="row">
                      <div class="col-lg-8 d-flex flex-column">
                        <div class="row flex-grow">
                          <div class="col-12 grid-margin stretch-card">
                            <div class="card card-rounded">
                              <div class="card-body">
                                <div class="d-sm-flex justify-content-between align-items-start">
                                  <div>
                                    <h4 class="card-title card-title-dash">Selamat Datang, Admin!</h4>
                                    <h5 class="card-subtitle card-subtitle-dash"><?= $_SESSION['nama_lengkap'] ?></h5>
                                    <p class="card-description">Sistem Informasi Rumah Sakit - Panel Administrator</p>
                                  </div>
                                  <div class="btn-wrapper">
                                    <a href="index.php?controller=Auth&action=logout" class="btn btn-outline-danger btn-sm">Logout</a>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-4 d-flex flex-column">
                        <div class="row flex-grow">
                          <div class="col-md-6 col-lg-12 grid-margin stretch-card">
                            <div class="card bg-primary card-rounded">
                              <div class="card-body pb-0">
                                <h4 class="card-title card-title-dash text-white mb-4">Status Server</h4>
                                <div class="row">
                                  <div class="col-sm-12">
                                    <p class="text-white mb-1">Waktu: <?= date('H:i:s') ?></p>
                                    <p class="text-white mb-1">Tanggal: <?= date('d/m/Y') ?></p>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-lg-12 d-flex flex-column">
                        <div class="row flex-grow">
                          <div class="col-12 grid-margin stretch-card">
                            <div class="card card-rounded">
                              <div class="card-body">
                                <h4 class="card-title card-title-dash">Statistik Sistem</h4>
                                <div class="row mt-3">
                                  <div class="col-lg-6 col-md-6 col-sm-6">
                                    <div class="card card-tale">
                                      <div class="card-body">
                                        <div class="d-flex">
                                          <div class="flex-grow-1">
                                            <p class="mb-0">Total Users</p>
                                            <h3 class="mb-2"><?= $stats['total_users'] ?></h3>
                                            <p class="text-success mb-0">Seluruh pengguna</p>
                                          </div>
                                          <i class="mdi mdi-account-multiple icon-lg text-primary ms-auto"></i>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                  <div class="col-lg-6 col-md-6 col-sm-6">
                                    <div class="card card-dark-blue">
                                      <div class="card-body">
                                        <div class="d-flex">
                                          <div class="flex-grow-1">
                                            <p class="mb-0">User Aktif</p>
                                            <h3 class="mb-2"><?= $stats['active_users'] ?></h3>
                                            <p class="text-success mb-0">Pengguna aktif</p>
                                          </div>
                                          <i class="mdi mdi-account-check icon-lg text-primary ms-auto"></i>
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

                    <div class="row">
                      <div class="col-lg-12 d-flex flex-column">
                        <div class="card card-rounded">
                          <div class="card-body">
                            <h4 class="card-title">Pengguna Terbaru</h4>
                            <div class="table-responsive">
                              <table class="table">
                                <thead>
                                  <tr>
                                    <th>Nama</th>
                                    <th>Username</th>
                                    <th>Jabatan</th>
                                    <th>Status</th>
                                  </tr>
                                </thead>
                                <tbody>
                                  <?php foreach ($stats['recent_users'] as $user): ?>
                                  <tr>
                                    <td><?= $user['nama_lengkap'] ?></td>
                                    <td><?= $user['username'] ?></td>
                                    <td><span class="badge badge-info"><?= $user['jabatan'] ?></span></td>
                                    <td><span class="badge badge-success">Aktif</span></td>
                                  </tr>
                                  <?php endforeach; ?>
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