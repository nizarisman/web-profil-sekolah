<!DOCTYPE html>
<html class="no-js" lang="en">
  <head>
    <meta charset="utf-8" />

    <!--====== Title ======-->
    <title><?=$title;?> | SMP ISLAM UNGARAN</title>

    <meta
      content="SMP ISLAM UNGARAN"
      name="description"
    />
    <meta
      content="smp islam ungaran, smp di ungaran, smp ungaran, smp islam, ungaran, informatika"
      name="keywords"
    />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!--====== Favicon Icon ======-->
    <link rel="shortcut icon" href="<?=base_url()?>src\logo\logo-sekolah.png" />

    <link rel="stylesheet" href="<?=base_url()?>src\main\css\vendor\plugins.min.css" />
    <link rel="stylesheet" href="<?=base_url()?>src\main\css\style.min.css" />

    <script src="<?=base_url()?>src\main\js\vendor\jquery-3.5.1.min.js"></script>
  </head>

  <body>
    <!--====== Header Start ======-->

    <header class="header-area">
      <div id="navigation" class="navigation navigation-landscape">
        <div class="container position-relative">
          <div class="row align-items-center">
            <div class="col-lg-3">
              <div class="header-logo">
                <a href="<?=site_url('/')?>"
                  ><img
                    src="<?=base_url()?>src/logo/logo-sic-2.png"
                    alt=""
                    style="width: 230px"
                /></a>
              </div>
            </div>
            <div class="col-lg-7 position-static">
              <div class="nav-toggle"></div>
              <nav class="nav-menus-wrapper">
                <ul class="nav-menu">
                  <li>
                    <a class="<?=($this->uri->segment(1)=="")? 'active':'';?>" href="<?=site_url('/')?>">Beranda</a>
                  </li>
                  <li>
                    <a href="#">Tentang</a>
                    <ul class="nav-dropdown nav-submenu">
                      <li>
                        <a class="<?=($this->uri->segment(1)=="sejarah")? 'active':'';?>" href="<?=site_url('sejarah')?>">Sejarah</a>
                      </li>
                      <li>
                        <a class="<?=($this->uri->segment(1)=="sambutan")? 'active':'';?>" href="<?=site_url('sambutan')?>"
                          >Sambutan Kepala Sekolah</a
                        >
                      </li>
                      <li>
                        <a class="<?=($this->uri->segment(1)=="visi-misi")? 'active':'';?>" href="<?=site_url('visi-misi')?>">Visi dan Misi</a>
                      </li>
                      <li>
                        <a class="<?=($this->uri->segment(1)=="struktur-organisasi")? 'active':'';?>" href="<?=site_url('struktur-organisasi')?>"
                          >Struktur Organisasi</a
                        >
                      </li>
                      <li>
                          <a class="<?=($this->uri->segment(1)=="fasilitas")? 'active':'';?>" href="<?=site_url('fasilitas')?>">Fasilitas</a>
                      </li>
                      <li>
                        <a class="<?=($this->uri->segment(1)=="guru")? 'active':'';?>" href="<?=site_url('guru')?>"
                          >Tenaga Kependidikan</a
                        >
                      </li>
                      <li><a class="<?=($this->uri->segment(1)=="prestasi")? 'active':'';?>" href="<?=site_url('prestasi')?>">Prestasi Sekolah</a></li>
                      <li>
                        <a class="<?=($this->uri->segment(1)=="ekstrakurikuler")? 'active':'';?>" href="<?=site_url('ekstrakurikuler')?>">Ekstrakurikuler</a>
                      </li>
                    </ul>
                  </li>
                  <li>
                    <a href="#">Portal</a>
                    <ul class="nav-dropdown nav-submenu">
                      <li>
                          <a class="<?=($this->uri->segment(1)=="beasiswa")? 'active':'';?>" href="<?=site_url('beasiswa');?>">
                            Beasiswa
                          </a>
                      </li>
                      <li>
                        <a class="<?=($this->uri->segment(1)=="berkas")? 'active':'';?>" href="<?=site_url('berkas');?>">
                          Berkas
                        </a>
                      </li>
                      <li>
                        <a class="<?=($this->uri->segment(1)=="galeri")? 'active':'';?>" href="<?=site_url('galeri');?>">
                          Galeri
                        </a>
                      </li>
                      <li>
                        <a class="<?=($this->uri->segment(1)=="pengumuman")? 'active':'';?>" href="<?=site_url('pengumuman');?>">
                          Pengumuman
                        </a>
                      </li>
                    </ul>
                  </li>
                  <li>
                    <a
                      href="https://bit.ly/PPDBSMPISLAMUNGARAN"
                      target="_blank"
                      >PPDB</a
                    >
                  </li>
                  <li>
                    <a class="<?=($this->uri->segment(1)=="kontak")? 'active':'';?>" href="<?=site_url('kontak');?>">
                      Kontak
                    </a>
                  </li>
                </ul>
              </nav>
            </div>
            <div class="col-lg-2 position-static">
              <div class="header-search">
                <form action="#">
                  <input type="text" placeholder="Search" />
                  <button><i class="fas fa-search"></i></button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </header>

    <!--====== Header Ends ======-->