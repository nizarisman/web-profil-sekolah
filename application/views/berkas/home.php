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
            <h2 class="title">Berkas</h2>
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
                  <th>Judul</th>
                  <th>Tanggal</th>
                  <th>Download</th>
                </tr>
              </thead>
              <tbody>
                <?php $no=1; foreach ($berkas as $row): ?>
                <tr>
                  <td><?=$no++;?></td>
                  <td><?=$row['title'];?></td>
                  <td><?=indo_date($row['created_at']);?></td>
                  <td>
                      <a href="#" class="btn btn-sm btn-secondary">
                        <i class="fa fa-download" aria-hidden="true"></i>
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