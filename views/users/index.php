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
                  <h4 class="card-title mb-0">Manajemen Users</h4>
                  <div>
                    <a href="index.php?controller=User&action=create" class="btn btn-primary btn-sm">
                      <i class="mdi mdi-plus"></i> Tambah User
                    </a>
                  </div>
                </div>
                
                <?php if (isset($_GET['success'])): ?>
                  <div class="alert alert-success mt-3"><?= $_GET['success'] ?></div>
                <?php endif; ?>
                
                <?php if (isset($_GET['error'])): ?>
                  <div class="alert alert-danger mt-3"><?= $_GET['error'] ?></div>
                <?php endif; ?>

                <div class="tab-content tab-content-basic">
                  <div class="tab-pane fade show active">
                    <div class="row">
                      <div class="col-lg-12 d-flex flex-column">
                        <div class="card card-rounded">
                          <div class="card-body">
                            <div class="table-responsive">
                              <table class="table">
                                <thead>
                                  <tr>
                                    <th>ID</th>
                                    <th>Username</th>
                                    <th>Nama Lengkap</th>
                                    <th>Jabatan</th>
                                    <th>Status</th>
                                    <th>Dibuat</th>
                                    <th>Aksi</th>
                                  </tr>
                                </thead>
                                <tbody>
                                  <?php foreach ($users as $user): ?>
                                  <tr>
                                    <td><?= $user['user_id'] ?></td>
                                    <td><?= $user['username'] ?></td>
                                    <td><?= $user['nama_lengkap'] ?></td>
                                    <td><span class="badge badge-info"><?= $user['jabatan'] ?></span></td>
                                    <td>
                                      <?php if ($user['status'] === 'aktif'): ?>
                                        <span class="badge badge-success">Aktif</span>
                                      <?php else: ?>
                                        <span class="badge badge-danger">Nonaktif</span>
                                      <?php endif; ?>
                                    </td>
                                    <td><?= date('d/m/Y', strtotime($user['created_at'])) ?></td>
                                    <td>
                                      <a href="index.php?controller=User&action=edit&id=<?= $user['user_id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                      <?php if ($user['user_id'] != $_SESSION['user_id']): ?>
                                        <a href="index.php?controller=User&action=delete&id=<?= $user['user_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus user ini?')">Hapus</a>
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