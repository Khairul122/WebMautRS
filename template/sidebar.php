<nav class="sidebar sidebar-offcanvas" id="sidebar">
  <ul class="nav">
    <li class="nav-item">
      <a class="nav-link" href="index.php?controller=Dashboard&action=index">
        <i class="mdi mdi-view-dashboard menu-icon"></i>
        <span class="menu-title">Dashboard</span>
      </a>
    </li>

    <li class="nav-item nav-category">Data Master</li>
    
    <li class="nav-item">
      <a class="nav-link" href="index.php?controller=RumahSakit&action=index">
        <i class="mdi mdi-hospital-building menu-icon"></i>
        <span class="menu-title">Rumah Sakit</span>
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link" href="index.php?controller=Kriteria&action=index">
        <i class="mdi mdi-format-list-bulleted menu-icon"></i>
        <span class="menu-title">Kriteria</span>
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link" href="index.php?controller=User&action=index">
        <i class="mdi mdi-account-group menu-icon"></i>
        <span class="menu-title">Manajemen User</span>
      </a>
    </li>

    <li class="nav-item nav-category">Evaluasi & Analisis</li>

    <li class="nav-item">
      <a class="nav-link" href="index.php?controller=Evaluasi&action=index">
        <i class="mdi mdi-clipboard-check menu-icon"></i>
        <span class="menu-title">Input Evaluasi</span>
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link" data-bs-toggle="collapse" href="#maut-menu" aria-expanded="false" aria-controls="maut-menu">
        <i class="mdi mdi-calculator menu-icon"></i>
        <span class="menu-title">Metode MAUT</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse" id="maut-menu">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item">
            <a class="nav-link" href="index.php?controller=Maut&action=index">
              <i class="mdi mdi-calculator-variant"></i> Perhitungan MAUT
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="index.php?controller=Maut&action=compare">
              <i class="mdi mdi-chart-line"></i> Perbandingan Tahun
            </a>
          </li>
        </ul>
      </div>
    </li>

  </ul>
</nav>