    <!--====== Page Banner Start ======-->

    <section class="page-banner">
      <div
        class="page-banner-bg bg_cover"
        style="background-image: url(<?=base_url()?>src/main/images/page-banner.jpeg)"
      >
        <div class="container">
          <div class="banner-content text-center">
            <h2 class="title">Ekstrakurikuler</h2>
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
            <?php if (count($ekskul)>0) { ?>
                <?php foreach ($ekskul as $row) {?>
                    <div class="col-lg-3 col-sm-6">
                        <div class="single-library text-center mt-30">
                            <div class="library-image">
                            <a href="<?=$row['link'];?>" target="_blank"
                                ><img src="<?=base_url()?>src/img/ekskul/<?=$row['picture'];?>" alt=""
                            /></a>
                            <span class="discount"></span>
                            </div>
                            <div class="library-content">
                            <h4 class="library-title">
                                <a href="<?=$row['link'];?>" target="_blank"><?=$row['title'];?></a>
                            </h4>
                            </div>
                        </div>
                    </div>
                <?php } ?>    
            <?php } else { ?>
                <div class="col-lg-12">
                    <div class="alert alert-danger" role="alert" style="width: 100%;">
                    Data belum tersedia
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