    <!--====== Page Banner Start ======-->

    <section class="page-banner">
      <div
        class="page-banner-bg bg_cover"
        style="background-image: url(<?=base_url()?>src/main/images/page-banner.jpeg)"
      >
        <div class="container">
          <div class="banner-content text-center">
            <h2 class="title">Galeri</h2>
          </div>
        </div>
      </div>
    </section>

    <!--====== Page Banner Ends ======-->

    <!--====== Content Start ======-->

    <div class="gallery-page">
      <div class="container">
        <div class="row">
        <?php if (count($galeri)>0) { ?>
            <?php foreach ($galeri as $row) {?>
                <div class="col-lg-4 col-sm-6">
                    <div class="single-gallery mt-30">
                        <a
                            class="image-popup"
                            href="<?=base_url()?>src/img/galeri/<?=$row['picture'];?>"
                        >
                            <img src="<?=base_url()?>src/img/galeri/<?=$row['picture'];?>" alt="gallery" />
                        </a>
                    </div>
                </div>
            <?php } ?>
        <?php } else { ?>
            <div class="col-lg-12 text-center">
              <img src="<?=base_url()?>src/img/illustration/empty.svg" style="height: 275px;" alt="404 Not Found">
                <div class="alert alert-danger mt-3" role="alert" style="width: 100%;">
                Data belum tersedia
                </div>
            </div>
        <?php } ?>
        </div>
        <div class="mt-5">
            <?php echo $pagination; ?>
        </div>
      </div>
    </div>

    <!--====== Content Ends ======-->