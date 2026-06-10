<!-- summernote -->
<link rel="stylesheet" href="<?=base_url()?>src/admin/plugins/summernote/summernote-bs4.css">
<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Program Unggulan</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?=site_url('admin/dashboard');?>">Dashboard</a></li>
              <li class="breadcrumb-item"><a href="<?=site_url('admin/keinformatikaan');?>">Program Unggulan</a></li>
              <li class="breadcrumb-item active">Ubah Data</li>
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
              <h3 class="card-title">Form Ubah Data</h3>

              <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse" data-toggle="tooltip" title="Collapse">
                  <i class="fas fa-minus"></i></button>
              </div>
            </div>
            <div class="card-body">
                <form action="<?=base_url('update-keinformatikaan');?>" method="post" enctype="multipart/form-data" autocomplete="off">
                    <input type="hidden" name="id" value="<?=$item['id'];?>">
                    <div class="form-group">
                        <label for="title">Nama Program</label>
                        <input type="text" name="title" id="title" value="<?=$item['title'];?>" class="form-control" placeholder="Tambahkan Nama Program.." required>
                    </div>
                    <div class="form-group">
                        <label for="tag">Tag</label>
                        <input type="text" name="tag" id="tag" value="<?=$item['tag'];?>" class="form-control" placeholder="#Adper.." required>
                    </div>
                    <div class="form-group">
                        <label for="description">Deskripsi Program</label>
                        <textarea id="summernote" name="description" class="form-control textarea"><?=$item['description'];?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="picture">Thumbnail Program</label>
                        <input type="file" name="picture" id="picture" class="form-control">
                    </div>
                    <ul>
                        <li>Ukuran gambar yang disarankan: 845 X 533</li>
                        <li>Kosongkan gambar jika tidak ingin diisi</li>
                    </ul>
                    <div class="form-group">
                        <a href="<?=site_url('admin/keinformatikaan');?>" class="btn btn-danger">Kembali</a>
                        <button type="submit" class="btn btn-primary">Ubah</button>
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
<!-- Summernote -->
<script src="<?=base_url()?>src/admin/plugins/summernote/summernote-bs4.min.js"></script>
<script>
$(document).ready(function(){
    $('#summernote').summernote({
        height: "500px",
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