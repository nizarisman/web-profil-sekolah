    <!--====== Page Banner Start ======-->

    <section class="page-banner">
      <div
        class="page-banner-bg bg_cover"
        style="background-image: url(<?=base_url()?>src/main/images/page-banner.jpeg)"
      >
        <div class="container">
          <div class="banner-content text-center">
            <h2 class="title">Program Unggulan</h2>
          </div>
        </div>
      </div>
    </section>

    <!--====== Page Banner Ends ======-->

    <!--====== Courses Details Start ======-->

    <section class="courses-details">
      <div class="container">
        <div class="row flex-row-reverse">
          <div class="col-lg-9">
            <div class="courses-details-content mt-50">
              <img src="<?=base_url()?>src/img/keinformatikaan/<?=$item['picture'];?>" alt="" />

              <h2 class="title"><?=$item['title'];?></h2>

              <p>
                  <?=$item['description'];?>
              </p>

            </div>
          </div>
          <div class="col-lg-3">
            <div class="courses-sidebar pt-20">
              <div class="courses-features mt-30">
                <div class="sidebar-title">
                  <h4 class="title">Program Lainya</h4>
                </div>
                <ul class="courses-features-items">
                <?php foreach ($keinformatikaan as $row) {?>
                    <li>
                        <a href="<?=site_url('keinformatikaan/'.$row['slug']);?>" style="text-decoration: none;">
                            <?=$row['title'];?>
                        </a>
                    </li>
                <?php } ?>  
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!--====== Courses Details Ends ======-->