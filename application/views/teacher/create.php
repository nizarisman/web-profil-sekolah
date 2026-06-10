<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Tenaga Kependidikan</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?=site_url('admin/dashboard');?>">Dashboard</a></li>
              <li class="breadcrumb-item"><a href="<?=site_url('admin/event');?>">Tenaga Kependidikan</a></li>
              <li class="breadcrumb-item active">Tambah Data</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-md-12">
          <div class="card card-secondary">
            <div class="card-header">
              <h3 class="card-title">Form Tambah Data</h3>

              <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse" data-toggle="tooltip" title="Collapse">
                  <i class="fas fa-minus"></i></button>
              </div>
            </div>
            <div class="card-body">
                <form action="<?=base_url('store-teachers');?>" method="post" enctype="multipart/form-data" autocomplete="off">
                    <div class="form-group">
                        <label for="nip">NIP / NUPTK</label>
                        <input type="text" name="nip" id="nip" class="form-control" placeholder="Tambahkan NIP.." required autofocus>
                    </div>
                    <div class="form-group">
                        <label for="nama">Nama</label>
                        <input type="text" name="nama" id="nama" class="form-control" placeholder="Tambahkan Nama.." required>
                    </div>
                    <div class="form-group">
                        <label for="jabatan">Jabatan</label>
                        <input type="text" name="jabatan" id="jabatan" class="form-control" placeholder="Tambahkan Jabatan.." required>
                    </div>
                    <div class="form-group">
                        <label for="kontak">Kontak</label>
                        <input type="text" name="kontak" id="kontak" class="form-control" placeholder="No.Telepon/WA.." required>
                    </div>
                    <div class="form-group">
                        <label for="date">Alamat</label>
                        <textarea name="alamat" class="form-control"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="text" name="email" id="email" class="form-control" placeholder="Tambahkan E-Mail.." required>
                    </div>
                    <div class="form-group">
                        <label for="picture">Foto</label>
                        <input type="file" name="picture" id="picture" class="form-control" required>
                    </div>
                    <ul>
                        <li>Ukuran gambar yang disarankan: 266 X 359</li>
                    </ul>
                    <div class="form-group">
                        <a href="<?=site_url('admin/teachers');?>" class="btn btn-danger">Kembali</a>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>  
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div>
      </div>
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
