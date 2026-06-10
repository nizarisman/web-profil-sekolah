<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?=$title;?> | SMP ISLAM UNGARAN </title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Favicon -->
  <link rel="shortcut icon" href="<?=base_url()?>src/logo/logo-sekolah.png" />
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?=base_url()?>src/admin/plugins/fontawesome-free/css/all.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="<?=base_url()?>src/admin/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?=base_url()?>src/admin/dist/css/adminlte.min.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="<?=base_url()?>src/admin/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- SweetAlert2 -->
  <link rel="stylesheet" href="<?=base_url()?>src/admin/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="<?=base_url()?>src/admin/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="<?=base_url()?>src/admin/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  
  <!-- Google Font: Source Sans Pro -->
  <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">

  <!-- jQuery -->
  <script src="<?=base_url()?>src/admin/plugins/jquery/jquery.min.js"></script>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      <li class="nav-item dropdown user-menu">
        <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
          <img src="<?=base_url()?>src/admin/dist/img/profile.png" class="user-image img-circle elevation-2">
          <span class="d-none d-md-inline">Hi, <?= $this->session->userdata('name');?></span>
        </a>
        <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
          <!-- User image -->
          <li class="user-header bg-info">
            <img src="<?=base_url()?>src/admin/dist/img/profile.png" class="img-circle elevation-2">
            <p>
              <?= $this->session->userdata('name');?>
              <small>Administrator</small>
            </p>
          </li>
          <!-- Menu Footer-->
          <li class="user-footer">
            <a href="<?=base_url('admin/pengaturan')?>" class="btn btn-info btn-flat">
              <i class="nav-icon fa fa-users"></i> Edit Profile
            </a>
            <a href="<?=base_url('logout')?>" class="btn btn-danger btn-flat float-right">
              <i class="fas fa-sign-out-alt"></i> Log out
            </a>
          </li>
        </ul>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="index3.html" class="brand-link">
      <img src="<?=base_url()?>src/logo/logo-sekolah.png" alt="Logo SMA" class="brand-image"
           style="opacity: .8">
      <span class="brand-text font-weight-light">SMP ISLAM UNGARAN</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column nav-flat" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          <li class="nav-header">DASHBOARD</li>
          <li class="nav-item">
            <a href="<?=site_url('admin/dashboard');?>" class="nav-link <?=($this->uri->segment(2)=="dashboard")? 'active':'';?>">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Dashboard
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?=site_url('admin/slider');?>" class="nav-link <?=($this->uri->segment(2)=="slider")? 'active':'';?>">
              <i class="nav-icon far fa-image"></i>
              <p>
                Slider
              </p>
            </a>
          </li>
          <li class="nav-header">POST</li>
          <li class="nav-item">
            <a href="<?=site_url('admin/news');?>" class="nav-link <?=($this->uri->segment(2)=="news")? 'active':'';?>">
              <i class="nav-icon fa fa-newspaper"></i>
              <p>
                Berita
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?=site_url('admin/event');?>" class="nav-link <?=($this->uri->segment(2)=="event")? 'active':'';?>">
              <i class="nav-icon fa fa-calendar"></i>
              <p>
                Acara
              </p>
            </a>
          </li>
          <li class="nav-header">TENTANG</li>
          <li class="nav-item">
            <a href="<?=site_url('admin/history');?>" class="nav-link <?=($this->uri->segment(2)=="history")? 'active':'';?>">
              <i class="nav-icon fa fa-history"></i>
              <p>
                Sejarah
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?=site_url('admin/sambutan');?>" class="nav-link <?=($this->uri->segment(2)=="sambutan")? 'active':'';?>">
              <i class="nav-icon fa fa-user"></i>
              <p>
                Sambutan Kepsek
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?=site_url('admin/visi-misi');?>" class="nav-link <?=($this->uri->segment(2)=="visi-misi")? 'active':'';?>">
              <i class="nav-icon fa fa-flag"></i>
              <p>
                Visi dan Misi
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?=site_url('admin/struktur');?>" class="nav-link <?=($this->uri->segment(2)=="struktur")? 'active':'';?>">
              <i class="nav-icon fa fa-sitemap"></i>
              <p>
                Struktur Organisasi
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?=site_url('admin/facilities');?>" class="nav-link <?=($this->uri->segment(2)=="facilities")? 'active':'';?>">
              <i class="nav-icon fa fa-building"></i>
              <p>
                Fasilitas
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?=site_url('admin/teachers');?>" class="nav-link <?=($this->uri->segment(2)=="teachers")? 'active':'';?>">
              <i class="nav-icon fa fa-user-circle"></i>
              <p>
                Tenaga Kependidikan
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?=site_url('admin/achievement');?>" class="nav-link <?=($this->uri->segment(2)=="achievement")? 'active':'';?>">
              <i class="nav-icon fa fa-trophy"></i>
              <p>
                Prestasi
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?=site_url('admin/keinformatikaan');?>" class="nav-link <?=($this->uri->segment(2)=="keinformatikaan")? 'active':'';?>">
              <i class="nav-icon fa fa-desktop"></i>
              <p>
                Program Unggulan
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?=site_url('admin/ekskul');?>" class="nav-link <?=($this->uri->segment(2)=="ekskul")? 'active':'';?>">
              <i class="nav-icon fa fa-info"></i>
              <p>
                Ekstrakurikuler
              </p>
            </a>
          </li>
          <li class="nav-header">PORTAL</li>
          <li class="nav-item">
            <a href="<?=site_url('admin/beasiswa');?>" class="nav-link <?=($this->uri->segment(2)=="beasiswa")? 'active':'';?>">
              <i class="nav-icon fa fa-graduation-cap"></i>
              <p>
                Beasiswa
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?=site_url('admin/berkas');?>" class="nav-link <?=($this->uri->segment(2)=="berkas")? 'active':'';?>">
              <i class="nav-icon fa fa-database"></i>
              <p>
                Berkas
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?=site_url('admin/pengumuman');?>" class="nav-link <?=($this->uri->segment(2)=="pengumuman")? 'active':'';?>">
              <i class="nav-icon fa fa-bullhorn"></i>
              <p>
                Pengumuman
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?=site_url('admin/galeri');?>" class="nav-link <?=($this->uri->segment(2)=="galeri")? 'active':'';?>">
              <i class="nav-icon far fa-image"></i>
              <p>
                Galeri
              </p>
            </a>
          </li>
          <li class="nav-header">PENGATURAN</li>
          <li class="nav-item">
            <a href="<?=site_url('admin/user');?>" class="nav-link">
              <i class="nav-icon fa fa-users"></i>
              <p>
                User
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?=site_url('admin/pengaturan');?>" class="nav-link">
              <i class="nav-icon fa fa-cog"></i>
              <p>
                Pengaturan
              </p>
            </a>
          </li>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>


 
