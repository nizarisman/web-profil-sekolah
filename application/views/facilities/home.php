    <!--====== Page Banner Start ======-->

    <section class="page-banner">
      <div
        class="page-banner-bg bg_cover"
        style="background-image: url(<?=base_url()?>src/main/images/page-banner.jpeg)"
      >
        <div class="container">
          <div class="banner-content text-center">
            <h2 class="title">Fasilitas</h2>
          </div>
        </div>
      </div>
    </section>

    <!--====== Page Banner Ends ======-->

    <!--====== Content Start ======-->

    <section class="shop-area">
      <div class="container">
        <div class="shop-wrapper">
          <div class="row">
            <?php if (count($facilities)>0) { ?>
                <?php foreach ($facilities as $row) {?>
                    <div class="col-lg-3 col-sm-6">
                        <div class="single-library text-center mt-30">
                            <div class="library-image">
                            <a href="#"
                                ><img src="<?=base_url()?>src/img/facilities/<?=$row['picture'];?>" alt=""
                            /></a>
                            <span class="discount"></span>
                            </div>
                            <div class="library-content">
                            <h4 class="library-title">
                                <a href="#"><?=$row['title'];?></a>
                            </h4>
                            </div>
                        </div>
                    </div>
                <?php } ?>    
            <?php } else { ?>
                <div class="col-lg-12">
                    <div class="alert alert-danger" role="alert" style="width: 100%;">
                    Fasilitas belum tersedia
                    </div>
                </div>
            <?php } ?>
          </div>
        </div>

        <div class="mt-5">
            <?php echo $pagination; ?>
        </div>
      </div>
    </section>

    <!--====== Content Ends ======-->