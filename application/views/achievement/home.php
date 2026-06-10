    <!--====== Page Banner Start ======-->

    <section class="page-banner">
      <div
        class="page-banner-bg bg_cover"
        style="background-image: url(<?=base_url()?>src/main/images/page-banner.jpeg)"
      >
        <div class="container">
          <div class="banner-content text-center">
            <h2 class="title">Prestasi</h2>
          </div>
        </div>
      </div>
    </section>

    <!--====== Page Banner Ends ======-->

    <!--====== Content Start ======-->

    <section class="top-courses-area">
      <div class="container">
        <div class="tab-content" id="myTabContent">
          <div class="tab-pane fade show active" id="list" role="tabpanel">
            <div class="courses-wrapper wrapper-2">
            <?php if (count($achievement)>0) { ?>
                <?php foreach ($achievement as $row) {?>    
                <div class="courses-col">
                    <div class="single-courses-2 courses-list mt-30">
                    <div class="courses-image">
                        <a href="#"
                        ><img
                            src="<?=base_url()?>src/img/achievement/<?=$row['picture'];?>"
                            alt="courses"
                        /></a>
                    </div>
                    <div class="courses-content">
                        <p class="courses-fee">Tahun: <span> <?=$row['year'];?></span></p>

                        <div class="courses-content-wrapper">
                        <h4 class="courses-title">
                            <a href="#"><?=$row['title'];?></a>
                        </h4>
                        <div class="duration-rating">
                            <div class="duration-fee">
                            <p class="duration">
                                Tingkat: <span> <?=$row['level'];?></span>
                            </p>
                            <p class="credit">Tim: <?=$row['team'];?></p>
                            </div>
                        </div>
                        </div>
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
        </div>

        <div class="mt-5">
            <?php echo $pagination; ?>
        </div>
      </div>
    </section>

    <!--====== Content Ends ======-->