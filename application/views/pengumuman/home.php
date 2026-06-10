    <!--====== Page Banner Start ======-->

    <section class="page-banner">
      <div
        class="page-banner-bg bg_cover"
        style="background-image: url(<?=base_url()?>src/main/images/page-banner.jpeg)"
      >
        <div class="container">
          <div class="banner-content text-center">
            <h2 class="title">Pengumuman</h2>
          </div>
        </div>
      </div>
    </section>

    <!--====== Page Banner Ends ======-->

    <!--====== Content Start ======-->

    <section class="">
      <div class="container">
        <?php if (count($pengumuman)>0) { ?>
            <?php foreach ($pengumuman as $row) {?>
                <div class="row">
                    <div class="col mt-30">
                        <div class="alert alert-primary" role="alert">
                        <?=$row['description'];?>
                        </div>
                    </div>
                </div>
            <?php } ?>
        <?php } else { ?>
            <div class="row">
                <div class="col mt-30">
                    <div class="alert alert-danger" role="alert">
                    Data Belum Tersedia
                    </div>
                </div>
            </div>
        <?php } ?>
      </div>
    </section>

    <!--====== Content Ends ======-->