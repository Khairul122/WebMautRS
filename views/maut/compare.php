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
                  <h4 class="card-title mb-0">Perbandingan Hasil MAUT Antar Tahun</h4>
                  <div>
                    <a href="index.php?controller=Maut&action=index" class="btn btn-secondary btn-sm">
                      <i class="mdi mdi-arrow-left"></i> Kembali
                    </a>
                  </div>
                </div>

                <div class="tab-content tab-content-basic">
                  <div class="tab-pane fade show active">
                    
                    <?php if (empty($comparisons)): ?>
                    <div class="row">
                      <div class="col-lg-12">
                        <div class="card card-rounded">
                          <div class="card-body text-center">
                            <div class="mb-4">
                              <i class="mdi mdi-chart-line text-muted" style="font-size: 64px;"></i>
                            </div>
                            <h5 class="text-muted">Tidak Ada Data untuk Dibandingkan</h5>
                            <p class="text-muted">
                              Minimal dibutuhkan 2 tahun dengan data perhitungan MAUT yang valid untuk melakukan perbandingan.
                            </p>
                            <a href="index.php?controller=Maut&action=index" class="btn btn-primary">
                              <i class="mdi mdi-calculator"></i> Mulai Perhitungan MAUT
                            </a>
                          </div>
                        </div>
                      </div>
                    </div>
                    <?php else: ?>
                    
                    <div class="row mb-4">
                      <div class="col-lg-12">
                        <div class="card card-rounded">
                          <div class="card-body">
                            <h5 class="card-title">
                              <i class="mdi mdi-trophy me-2"></i>Top 3 Rumah Sakit per Tahun
                            </h5>
                            <div class="table-responsive">
                              <table class="table table-bordered">
                                <thead class="table-light">
                                  <tr>
                                    <th class="text-center">Ranking</th>
                                    <?php foreach ($comparisons as $tahun => $data): ?>
                                      <th class="text-center">
                                        <strong>Tahun <?= $tahun ?></strong>
                                        <br><small class="text-muted"><?= $data['total_rs'] ?> RS</small>
                                      </th>
                                    <?php endforeach; ?>
                                  </tr>
                                </thead>
                                <tbody>
                                  <?php for ($rank = 1; $rank <= 3; $rank++): ?>
                                  <tr>
                                    <td class="text-center">
                                      <?php if ($rank == 1): ?>
                                        <span class="badge badge-warning">
                                          <i class="mdi mdi-trophy"></i> #<?= $rank ?>
                                        </span>
                                      <?php elseif ($rank <= 3): ?>
                                        <span class="badge badge-info">#<?= $rank ?></span>
                                      <?php endif; ?>
                                    </td>
                                    <?php foreach ($comparisons as $tahun => $data): ?>
                                      <td class="text-center">
                                        <?php
                                        $rsData = null;
                                        foreach ($data['top_rs'] as $rsId => $rs) {
                                          if ($rs['rank'] == $rank) {
                                            $rsData = $rs;
                                            break;
                                          }
                                        }
                                        ?>
                                        <?php if ($rsData): ?>
                                          <div>
                                            <span class="badge badge-primary mb-1"><?= htmlspecialchars($rsData['rs_info']['kode_rs']) ?></span>
                                            <br><strong><?= htmlspecialchars($rsData['rs_info']['nama_rs']) ?></strong>
                                            <br><small class="text-success">Skor: <?= number_format($rsData['score'], 2) ?></small>
                                          </div>
                                        <?php else: ?>
                                          <span class="text-muted">-</span>
                                        <?php endif; ?>
                                      </td>
                                    <?php endforeach; ?>
                                  </tr>
                                  <?php endfor; ?>
                                </tbody>
                              </table>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="row mb-4">
                      <div class="col-lg-12">
                        <div class="card card-rounded">
                          <div class="card-body">
                            <h5 class="card-title">
                              <i class="mdi mdi-chart-bar me-2"></i>Statistik Perbandingan
                            </h5>
                            <div class="table-responsive">
                              <table class="table table-striped">
                                <thead>
                                  <tr>
                                    <th>Tahun</th>
                                    <th class="text-center">Total RS</th>
                                    <th class="text-center">Skor Tertinggi</th>
                                    <th class="text-center">Skor Terendah</th>
                                    <th class="text-center">Rata-rata Skor</th>
                                    <th class="text-center">Pemenang</th>
                                  </tr>
                                </thead>
                                <tbody>
                                  <?php foreach ($comparisons as $tahun => $data): ?>
                                  <tr>
                                    <td><strong><?= $tahun ?></strong></td>
                                    <td class="text-center"><?= $data['total_rs'] ?></td>
                                    <td class="text-center">
                                      <span class="text-success fw-bold">
                                        <?= number_format(max(array_column($data['top_rs'], 'score')), 2) ?>
                                      </span>
                                    </td>
                                    <td class="text-center">
                                      <span class="text-danger fw-bold">
                                        <?= number_format(min(array_column($data['top_rs'], 'score')), 2) ?>
                                      </span>
                                    </td>
                                    <td class="text-center">
                                      <span class="text-info fw-bold">
                                        <?= number_format(array_sum(array_column($data['top_rs'], 'score')) / count($data['top_rs']), 2) ?>
                                      </span>
                                    </td>
                                    <td class="text-center">
                                      <?php
                                      $winner = reset($data['top_rs']);
                                      ?>
                                      <div>
                                        <span class="badge badge-warning mb-1"><?= htmlspecialchars($winner['rs_info']['kode_rs']) ?></span>
                                        <br><small><?= htmlspecialchars($winner['rs_info']['nama_rs']) ?></small>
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

                    <div class="row">
                      <div class="col-lg-6">
                        <div class="card card-rounded">
                          <div class="card-body">
                            <h5 class="card-title">
                              <i class="mdi mdi-information me-2"></i>Ringkasan Perbandingan
                            </h5>
                            <div class="mb-3">
                              <div class="d-flex justify-content-between mb-2">
                                <span>Tahun yang Dibandingkan:</span>
                                <span class="fw-bold"><?= count($comparisons) ?> tahun</span>
                              </div>
                              <div class="d-flex justify-content-between mb-2">
                                <span>Total RS Dievaluasi:</span>
                                <span class="fw-bold"><?= array_sum(array_column($comparisons, 'total_rs')) ?> RS</span>
                              </div>
                              <div class="d-flex justify-content-between mb-2">
                                <span>Skor Tertinggi Keseluruhan:</span>
                                <span class="fw-bold text-success">
                                  <?php
                                  $allScores = [];
                                  foreach ($comparisons as $data) {
                                    $allScores = array_merge($allScores, array_column($data['top_rs'], 'score'));
                                  }
                                  echo number_format(max($allScores), 2);
                                  ?>
                                </span>
                              </div>
                              <div class="d-flex justify-content-between">
                                <span>Periode Evaluasi:</span>
                                <span class="fw-bold">
                                  <?= min(array_keys($comparisons)) ?> - <?= max(array_keys($comparisons)) ?>
                                </span>
                              </div>
                            </div>
                            
                            <div class="alert alert-info">
                              <small>
                                <i class="mdi mdi-lightbulb me-2"></i>
                                Perbandingan ini membantu melihat konsistensi performa rumah sakit antar tahun.
                              </small>
                            </div>
                          </div>
                        </div>
                      </div>
                      
                      <div class="col-lg-6">
                        <div class="card card-rounded">
                          <div class="card-body">
                            <h5 class="card-title">
                              <i class="mdi mdi-chart-line me-2"></i>Tren Pemenang
                            </h5>
                            <div class="mb-3">
                              <?php
                              $winners = [];
                              foreach ($comparisons as $tahun => $data) {
                                $winner = reset($data['top_rs']);
                                $rsName = $winner['rs_info']['nama_rs'];
                                if (!isset($winners[$rsName])) {
                                  $winners[$rsName] = [];
                                }
                                $winners[$rsName][] = $tahun;
                              }
                              ?>
                              <?php foreach ($winners as $rsName => $years): ?>
                              <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                  <span class="fw-bold"><?= htmlspecialchars($rsName) ?></span>
                                  <span class="badge badge-primary"><?= count($years) ?>x Juara</span>
                                </div>
                                <div class="text-muted">
                                  <small>Tahun: <?= implode(', ', $years) ?></small>
                                </div>
                                <div class="progress mt-2" style="height: 6px;">
                                  <div class="progress-bar bg-primary" 
                                       style="width: <?= (count($years) / count($comparisons)) * 100 ?>%"></div>
                                </div>
                              </div>
                              <?php endforeach; ?>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <?php endif; ?>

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