    <!-- DataTables -->
    <link rel="stylesheet" href="<?=base_url()?>src/admin/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="<?=base_url()?>src/admin/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <!--====== Page Banner Start ======-->

    <section class="page-banner">
      <div
        class="page-banner-bg bg_cover"
        style="background-image: url(<?=base_url()?>src/main/images/page-banner.jpeg)"
      >
        <div class="container">
          <div class="banner-content text-center">
            <h2 class="title">Beasiswa</h2>
          </div>
        </div>
      </div>
    </section>

    <!--====== Page Banner Ends ======-->

     <!--====== Content Start ======-->

    <section class="notice-area">
      <div class="container">
        <div class="row">
          <div class="col-lg-12">
            <div class="section-title-2">
            <table id="example1" class="table table-bordered table-striped">
              <thead>
                <tr>
                  <th>No.</th>
                  <th>Beasiswa</th>
                  <th>Penyelenggara</th>
                  <th>Deadline</th>
                  <th>Lihat</th>
                </tr>
              </thead>
              <tbody>
                <?php $no=1; foreach ($beasiswa as $row): ?>
                <tr>
                  <td><?=$no++;?></td>
                  <td><?=$row['title'];?></td>
                  <td><?=$row['organizer'];?></td>
                  <td><?=$row['deadline'];?></td>
                  <td>
                      <a href="#" data-toggle="modal" data-target="#detailModal<?=$row['id'];?>" class="btn btn-sm btn-primary">
                        <i class="fa fa-search-plus" aria-hidden="true"></i>
                      </a>
                  </td>
                </tr>
                <?php endforeach ?>
              </tbody>
            </table>
            </div>
          </div>
        </div>
      </div>
    </section>

<?php 
  foreach ($beasiswa as $row) {
  $id = $row['id'];
  $title = $row['title'];
  $organizer = $row['organizer'];
  $deadline = $row['deadline'];
  $link = $row['link'];
  $description = $row['description'];   
?>
<!-- Modal Detail -->
<div class="modal fade" id="detailModal<?=$id;?>" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="detailModal<?=$id;?>">Informasi Beasiswa</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <table class="table table-striped" id="users">
            <tbody>                
                <tr>                    
                    <td width="200px">Judul</td>
                    <td width="50px">:</td>
                    <td><?=$title;?></td>
                </tr>
                <tr>                    
                    <td width="100px">Penyelenggara</td>
                    <td width="50px">:</td>
                    <td><?=$organizer;?></td>
                </tr>
                <tr>                    
                    <td width="100px">Deadline</td>
                    <td width="50px">:</td>
                    <td><?=$deadline;?></td>
                </tr>
                <tr>                    
                    <td width="100px">Link Informasi</td>
                    <td width="50px">:</td>
                    <td><a href="<?=$link;?>" target="_blank">Klik Disini</a></td>
                </tr>
                <tr>                    
                    <td width="100px">Detail Informasi</td>
                    <td width="50px">:</td>
                    <td><?=$description;?></td>
                </tr>
            </tbody>
        </table>      
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>
<?php } ?>

    <!--====== Content Ends ======-->

    <!-- DataTables -->
    <script src="<?=base_url()?>src/admin/plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="<?=base_url()?>src/admin/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="<?=base_url()?>src/admin/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
    <script src="<?=base_url()?>src/admin/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
    <script>
    $(function () {
        $("#example1").DataTable({
        "responsive": true,
        "autoWidth": false,
        });
    });
    </script>