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
                  <h4 class="card-title mb-0">Edit User</h4>
                  <div>
                    <a href="index.php?controller=User&action=index" class="btn btn-secondary btn-sm">
                      <i class="mdi mdi-arrow-left"></i> Kembali
                    </a>
                  </div>
                </div>
                
                <?php if (isset($_GET['error'])): ?>
                  <div class="alert alert-danger mt-3"><?= $_GET['error'] ?></div>
                <?php endif; ?>

                <div class="tab-content tab-content-basic">
                  <div class="tab-pane fade show active">
                    <div class="row">
                      <div class="col-lg-8">
                        <div class="card card-rounded">
                          <div class="card-body">
                            <form action="index.php?controller=User&action=update" method="POST">
                              <input type="hidden" name="user_id" value="<?= $user['user_id'] ?>">
                              
                              <div class="form-group">
                                <label for="username">Username</label>
                                <input type="text" class="form-control" id="username" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>
                              </div>
                              
                              <div class="form-group">
                                <label for="nama_lengkap">Nama Lengkap</label>
                                <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" value="<?= htmlspecialchars($user['nama_lengkap']) ?>" required>
                              </div>
                              
                              <div class="form-group">
                                <label for="jabatan">Jabatan</label>
                                <select class="form-control" id="jabatan" name="jabatan" required>
                                  <option value="">Pilih Jabatan</option>
                                  <option value="Admin" <?= $user['jabatan'] === 'Admin' ? 'selected' : '' ?>>Admin</option>
                                  <option value="Operator" <?= $user['jabatan'] === 'Operator' ? 'selected' : '' ?>>Operator</option>
                                </select>
                              </div>
                              
                              <div class="form-group">
                                <label for="status">Status</label>
                                <select class="form-control" id="status" name="status" required>
                                  <option value="aktif" <?= $user['status'] === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                                  <option value="nonaktif" <?= $user['status'] === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                                </select>
                              </div>
                              
                              <div class="form-group mt-4">
                                <button type="submit" class="btn btn-primary">Update User</button>
                                <a href="index.php?controller=User&action=index" class="btn btn-secondary">Batal</a>
                              </div>
                            </form>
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