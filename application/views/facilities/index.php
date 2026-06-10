<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Fasilitas</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?=site_url('admin/dashboard');?>">Dashboard</a></li>
            <li class="breadcrumb-item active">Fasilitas</li>
          </ol>
        </div>
      </div>
    </div><!-- /.container-fluid -->
  </section>

  <div class="flash-data" data-flashdata="<?=$this->session->flashdata('sukses');?>"></div>
  <div class="flash-data-gagal" data-flashdatagagal="<?=$this->session->flashdata('gagal');?>"></div>

  <!-- Main content -->
  <section class="content">

    <!-- Default box -->
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">
          Fasilitas 
          <button type="button" class="btn btn-outline-primary" data-toggle="modal" data-target="#addModal">
            Tambah Baru
          </button>
        </h3>

        <div class="card-tools">
          <button type="button" class="btn btn-tool" data-card-widget="collapse" data-toggle="tooltip" title="Collapse">
            <i class="fas fa-minus"></i></button>
            <button type="button" class="btn btn-tool" data-card-widget="remove" data-toggle="tooltip" title="Remove">
              <i class="fas fa-times"></i></button>
            </div>
          </div>
          <div class="card-body">
            <table id="example1" class="table table-bordered table-striped">
              <thead>
                <tr>
                  <th>No.</th>
                  <th>Judul</th>
                  <th>Foto</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php $no=1; foreach ($item as $row): ?>
                <tr>
                  <td><?=$no++;?></td>
                  <td><?=$row['title'];?></td>
                  <td>
                    <img src="<?=site_url()?>src/img/facilities/<?=$row['picture'];?>" class="img-fluid rounded" style="height: 150px;">
                  </td>
                  <td>
                    <a href="#" data-toggle="modal" data-target="#updateModal<?=$row['id'];?>" class="btn btn-sm btn-primary">
                      <i class="fa fa-edit" aria-hidden="true"></i>
                    </a>
                    <a href="<?=base_url('delete-facilities/'.$row['id'])?>" class="btn btn-sm btn-danger tombol-hapus">
                      <i class="fa fa-trash" aria-hidden="true"></i>
                    </a>
                  </td>
                </tr>
                <?php endforeach ?>
              </tbody>
            </table>
          </div>
          <!-- /.card-body -->
          <div class="card-footer">
            
          </div>
          <!-- /.card-footer-->
        </div>
        <!-- /.card -->

      </section>
      <!-- /.content -->
    </div>
  <!-- /.content-wrapper -->

<!-- Modal Add -->
<div class="modal fade" id="addModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addModal">Tambah Fasilitas</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="<?=base_url('store-facilities')?>" method="POST" enctype="multipart/form-data" autocomplete="off">
        <div class="modal-body">
          <div class="form-group">
            <label for="title">Judul</label>
            <input type="text" class="form-control" name="title" placeholder="Masukan Judul.." required autofocus>
          </div>
          <div class="form-group">
            <label for="picture">Foto</label>
            <input type="file" class="form-control" name="picture" required>
          </div>
        </div>
        <ul>
          <li>Ukuran gambar yang disarankan: 271 X 281 Pixel</li>
        </ul>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php 
  foreach ($item as $row) {
  $id = $row['id'];
  $title = $row['title'];
  $picture = $row['picture'];    
?>
<!-- Modal Update -->
<div class="modal fade" id="updateModal<?=$id;?>" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="updateModal<?=$id;?>">Ubah Fasilitas</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="<?=base_url('update-facilities')?>" method="POST" enctype="multipart/form-data" autocomplete="off">
        <input type="hidden" name="id" value="<?=$id;?>">
        <div class="modal-body">
          <div class="form-group">
            <label for="title">Judul</label>
            <input type="text" class="form-control" value="<?=$title;?>" name="title" placeholder="Masukan Judul.." required>
          </div>
          <div class="form-group">
            <label for="picture">Foto</label>
            <input type="file" class="form-control" name="picture">
          </div>
        </div>
        <ul>
          <li>Ukuran gambar yang disarankan: 271 X 281 Pixel</li>
          <li>Kosongkan gambar jika tidak ingin diubah</li>
        </ul>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php } ?>