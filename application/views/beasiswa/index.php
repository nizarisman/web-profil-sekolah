<!-- summernote -->
<link rel="stylesheet" href="<?=base_url()?>src/admin/plugins/summernote/summernote-bs4.css">
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Beasiswa</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?=site_url('admin/dashboard');?>">Dashboard</a></li>
            <li class="breadcrumb-item active">Beasiswa</li>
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
          Beasiswa 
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
                  <th>Penyelenggara</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php $no=1; foreach ($item as $row): ?>
                <tr>
                  <td><?=$no++;?></td>
                  <td><?=$row['title'];?></td>
                  <td><?=$row['organizer'];?></td>
                  <td>
                    <a href="#" data-toggle="modal" data-target="#updateModal<?=$row['id'];?>" class="btn btn-sm btn-primary">
                      <i class="fa fa-edit" aria-hidden="true"></i>
                    </a>
                    <a href="<?=base_url('delete-beasiswa/'.$row['id'])?>" class="btn btn-sm btn-danger tombol-hapus">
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
        <h5 class="modal-title" id="addModal">Tambah Beasiswa</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="<?=base_url('store-beasiswa')?>" method="POST" enctype="multipart/form-data" autocomplete="off">
        <div class="modal-body">
          <div class="form-group">
            <label for="title">Judul</label>
            <input type="text" class="form-control" name="title" placeholder="Masukan Judul Beasiswa.." required autofocus>
          </div>
          <div class="form-group">
            <label for="organizer">Penyelenggara</label>
            <input type="text" class="form-control" name="organizer" placeholder="Masukan Penyelenggara Beasiswa.." required>
          </div>
          <div class="form-group">
            <label for="deadline">Deadline</label>
            <input type="text" class="form-control" name="deadline" placeholder="Masukan Deadline Pendaftaran.." required>
          </div>
          <div class="form-group">
            <label for="link">Link Informasi</label>
            <input type="text" class="form-control" name="link" placeholder="Masukan Deadline Pendaftaran.." required>
          </div>
          <div class="form-group">
            <label for="description">Deskripsi</label>
            <textarea id="summernote" name="description" class="form-control textarea" required></textarea>
          </div>
        </div>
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
  $organizer = $row['organizer'];
  $deadline = $row['deadline'];
  $link = $row['link'];
  $description = $row['description'];   
?>
<!-- Modal Update -->
<div class="modal fade" id="updateModal<?=$id;?>" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="updateModal<?=$id;?>">Ubah Beasiswa</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="<?=base_url('update-beasiswa')?>" method="POST" enctype="multipart/form-data" autocomplete="off">
        <input type="hidden" name="id" value="<?=$id;?>">
        <div class="modal-body">
          <div class="form-group">
            <label for="title">Judul</label>
            <input type="text" class="form-control" value="<?=$title;?>" name="title" placeholder="Masukan Judul.." required>
          </div>
          <div class="form-group">
            <label for="organizer">Penyelenggara</label>
            <input type="text" class="form-control" value="<?=$organizer;?>" name="organizer" placeholder="Masukan Penyelenggara Beasiswa.." required>
          </div>
          <div class="form-group">
            <label for="deadline">Deadline</label>
            <input type="text" class="form-control" value="<?=$deadline;?>" name="deadline" placeholder="Masukan Deadline Pendaftaran.." required>
          </div>
          <div class="form-group">
            <label for="link">Link Informasi</label>
            <input type="text" class="form-control" value="<?=$link;?>" name="link" placeholder="Masukan Deadline Pendaftaran.." required>
          </div>
          <div class="form-group">
            <label for="description">Deskripsi</label>
            <textarea id="summernote2" name="description" class="form-control textarea" required>
            <?=$description;?></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Ubah</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php } ?>
<!-- Summernote -->
<script src="<?=base_url()?>src/admin/plugins/summernote/summernote-bs4.min.js"></script>
<script>
$(document).ready(function(){
    $('#summernote').summernote({
        height: "250px",
        callbacks: {
            onImageUpload: function(image) {
                uploadImage(image[0]);
            },
            onMediaDelete : function(target) {
                deleteImage(target[0].src);
            }
        }
    });

    $('#summernote2').summernote({
        height: "250px",
        callbacks: {
            onImageUpload: function(image) {
                uploadImage(image[0]);
            },
            onMediaDelete : function(target) {
                deleteImage(target[0].src);
            }
        }
    });

    function uploadImage(image) {
        var data = new FormData();
        data.append("image", image);
        $.ajax({
            url: "<?=site_url('store-image')?>",
            cache: false,
            contentType: false,
            processData: false,
            data: data,
            type: "POST",
            success: function(url) {
                $('#summernote').summernote("insertImage", url);
            },
            error: function(data) {
                console.log(data);
            }
        });
    }

    function deleteImage(src) {
        $.ajax({
            data: {src : src},
            type: "POST",
            url: "<?=site_url('delete-image')?>",
            cache: false,
            success: function(response) {
                console.log(response);
            }
        });
    }
});
</script>