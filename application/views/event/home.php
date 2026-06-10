    <!--====== Page Banner Start ======-->

    <section class="page-banner">
      <div
        class="page-banner-bg bg_cover"
        style="background-image: url(<?=base_url()?>src/main/images/page-banner.jpeg)"
      >
        <div class="container">
          <div class="banner-content text-center">
            <h2 class="title">Acara</h2>
          </div>
        </div>
      </div>
    </section>

    <!--====== Page Banner Ends ======-->

    <!--====== Event Start ======-->

    <section class="event-page">
      <div class="container">
        <div class="row">
        <?php if (count($event)>0) { ?>
          <?php foreach ($event as $row) {?>
            <div class="col-lg-3 col-sm-6">
              <div class="single-event text-center mt-30">
                <span class="time"><?=$row['time'];?></span>
                <span class="date"><?=indo_date($row['date']);?></span>
                <h4 class="event-title">
                  <a href="<?=site_url('acara/detail/'.$row['slug']);?>"><?=limit_text($row['title'],4);?></a>
                </h4>
                <p class="place">Tempat: <?=$row['place'];?></p>
                <a href="<?=site_url('acara/detail/'.$row['slug']);?>" class="more"
                  >Selengkapnya <i class="far fa-chevron-right"></i
                ></a>
              </div>
            </div>
          <?php } ?>
        <?php } else { ?>
            <div class="col-lg-12 text-center">
              <img src="<?=base_url()?>src/img/illustration/empty.svg" style="height: 275px;" alt="404 Not Found">
                <div class="alert alert-danger mt-3" role="alert" style="width: 100%;">
                Data acara belum tersedia
                </div>
            </div>
        <?php } ?>
        </div>
        <div class="mt-5">
            <?php echo $pagination; ?>
        </div>
      </div>
    </section>

    <!--====== Event Ends ======-->