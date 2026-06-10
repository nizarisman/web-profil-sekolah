    <!--====== Page Banner Start ======-->

    <section class="page-banner">
      <div
        class="page-banner-bg bg_cover"
        style="background-image: url(<?=base_url()?>src/main/images/page-banner.jpeg)"
      >
        <div class="container">
          <div class="banner-content text-center">
            <h2 class="title">Detail Acara</h2>
          </div>
        </div>
      </div>
    </section>

    <!--====== Page Banner Ends ======-->

    <!--====== Event Details Start ======-->

    <section class="event-details">
      <div class="container">
        <div class="row">
          <div class="col-lg-9">
            <div class="event-details-content mt-50">
              <img src="<?=base_url()?>src/img/event/<?=$item['picture'];?>" alt="" />

              <h2 class="title"><?=$item['title'];?></h2>

              <?=$item['description'];?>

            </div>
          </div>
          <div class="col-lg-3">
            <div class="event-sidebar pt-20">
              <div class="event-features mt-30">
                <div class="sidebar-title">
                  <h4 class="title">Informasi Acara</h4>
                </div>
                <ul class="event-features-items">
                  <li>Tanggal <strong><?=indo_date($item['date']);?></strong></li>
                  <li>Jam <strong><?=$item['time'];?></strong></li>
                  <li>Tempat <strong><?=$item['place'];?></strong></li>
                  <li>Kouta <strong><?=$item['seat'];?></strong></li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!--====== Event Details Ends ======-->