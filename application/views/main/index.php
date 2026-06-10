    <!--====== Slider Start ======-->

    <section class="slider-area slider-02 slider-active">
    <?php foreach ($sliders as $slider) {?>
      <div
        class="single-slider d-flex align-items-center bg_cover"
        style="background-image: url(<?=base_url()?>src/img/slider/<?=$slider['picture'];?>)"
      >
        <div class="container">
          <div class="slider-content slider-content-3 text-center">
            <h2 class="title" data-animation="fadeInUp" data-delay="0.2s">
              <?=$slider['title'];?>
            </h2>
          </div>
        </div>
      </div>
    <?php } ?>
    </section>

    <!--====== Slider Ends ======-->

    <!--====== About Start ======-->

    <section class="about-area">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-5">
            <div class="about-content mt-40">
              <h2 class="about-title">
                SMP ISLAM UNGARAN <span></span>
              </h2>
              <span class="line"></span>
              <p>
                SMP ISLAM UNGARAN - Menjadi SMP Unggulan yang Menghasilkan Sumber Daya Manusia yang Berakhlakul Karimah, Bermutu, Berdaya Saing Tinggi. <br> 
                <br> Serta Mencetak Lulusan yang Cerdas, Terampil dan Mandiri.
              </p>
              <a href="<?=site_url('sejarah')?>" class="main-btn">Selengkapnya</a>
            </div>
          </div>
          <div class="col-lg-7">
            <div class="about-image mt-50">
              <div class="single-image image-1">
                <img src="<?=base_url()?>src\main\images\about\about-1.jpg" alt="" />
              </div>
              <div class="single-image image-2">
                <img src="<?=base_url()?>src\main\images\about\about-2.png" alt="" />
              </div>
              <div class="single-image image-3">
                <img src="<?=base_url()?>src\main\images\about\about-3.png" alt="" />
              </div>
              <div class="single-image image-4">
                <img src="<?=base_url()?>src\main\images\about\about-4.png" alt="" />
              </div>

              <div class="about-icon icon-1">
                <img src="<?=base_url()?>src\main\images\about\icon\icon-1.png" alt="" />
              </div>
              <div class="about-icon icon-2">
                <img src="<?=base_url()?>src\main\images\about\icon\icon-2.png" alt="" />
              </div>
              <div class="about-icon icon-3">
                <img src="<?=base_url()?>src\main\images\about\icon\icon-3.png" alt="" />
              </div>
              <div class="about-icon icon-4">
                <img src="<?=base_url()?>src\main\images\about\icon\icon-4.png" alt="" />
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!--====== About Ends ======-->

    <!--====== Top Course Start ======-->

    <section class="top-courses-area">
      <div class="container">
        <div class="row">
          <div class="col-lg-8">
            <div class="section-title mt-40">
              <h2 class="title">
                Program <br />
                Unggulan
              </h2>
              <p>
                Didukung 11 Guru dan Kurikulum yang Kompeten dibidangnya masing-masing.
              </p>
            </div>
          </div>
        </div>
        <div
          class="courses-wrapper wow fadeInUpBig"
          data-wow-duration="1s"
          data-wow-delay="0.2s"
        >
          <div class="row">
            <?php foreach ($keinformatikaan as $row) {?> 
            <div class="col-lg-3 col-sm-6 courses-col">
              <div class="single-courses-2 mt-30">
                <div class="courses-image">
                  <a href="<?=site_url('keinformatikaan/'.$row['slug']);?>"
                    ><img
                      src="<?=base_url()?>src/img/keinformatikaan/<?=$row['picture'];?>"
                      alt="courses"
                  /></a>
                </div>
                <div class="courses-content">
                  <a href="<?=site_url('keinformatikaan/'.$row['slug']);?>" class="category"><?=$row['tag'];?></a>
                  <h4 class="courses-title">
                    <a href="<?=site_url('keinformatikaan/'.$row['slug']);?>"
                      ><?=$row['title'];?></a
                    >
                  </h4>
                </div>
              </div>
            </div>
            <?php } ?>
          </div>
        </div>
      </div>
    </section>

    <!--====== Top Course Ends ======-->

    <!--====== Blog Start ======-->

    <section class="blog-area-2 mt-5">
      <h4 class="trending-title">Berita Terbaru</h4>
      <div class="container">
        <div class="row">
          <div class="col-lg-5">
            <div class="section-title-2">
              <h2 class="title">Berita Terbaru</h2>
              <span class="line"></span>
            </div>
          </div>
        </div>
        <div class="blog-wrapper">
          <div class="row blog-active">
          <?php if (count($news)>0) { ?>
              <?php foreach ($news as $row) {?> 
                <div class="col-lg-12">
                  <div class="single-blog mt-30">
                    <div class="blog-image">
                      <a href="<?=site_url('berita/detail/'.$row['slug']);?>">
                        <img src="<?=base_url()?>src/img/news/<?=$row['picture'];?>" alt="blog" />
                      </a>
                    </div>
                    <div class="blog-content">
                      <ul class="meta">
                        <li><a href="#"><?=indo_date($row['created_at'], true);?></a></li>
                        <li><a href="#"><?=$row['author'];?></a></li>
                      </ul>
                      <h4 class="blog-title">
                        <a href="<?=site_url('berita/detail/'.$row['slug']);?>"
                          ><?=limit_text($row['title'],5);?></a
                        >
                      </h4>
                      <a href="<?=site_url('berita/detail/'.$row['slug']);?>" class="more"
                        >Selengkapnya <i class="fal fa-chevron-right"></i
                      ></a>
                    </div>
                  </div>
                </div>
              <?php } ?>
          <?php } else { ?>
              <div class="col-lg-12">
                <div class="alert alert-danger" role="alert" style="width: 100%;">
                  Berita belum tersedia
                </div>
              </div>
          <?php } ?>
          </div>
          <a href="<?=site_url('berita');?>" class="more-post">Lebih Banyak</a>
        </div>
      </div>
    </section>

    <!--====== Blog Ends ======-->

    <!--====== Event Start ======-->

    <section class="event-area">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-6">
            <div class="event-image mt-50">
              <img src="<?=base_url()?>src\main\images\acara.jpg" alt="" />
            </div>
          </div>
          <div class="col-lg-6">
            <div class="event-title mt-40">
              <div class="section-title-2">
                <h2 class="title">
                  Acara <br />
                  yang Akan Datang
                </h2>
                <span class="line"></span>
                <p>
                  Informasi mengenai seminar, workshop dan kegiatan sekolah
                  lainya.
                </p>
              </div>
            </div>
          </div>
        </div>
        <div class="row">
        <?php if (count($event)>0) { ?>
            <?php foreach ($event as $row) {?>
              <div class="col-lg-6">
                <div class="event-wrapper-2">
                  <div
                    class="single-event-2 wow fadeInUpBig"
                    data-wow-duration="1s"
                    data-wow-delay="0.2s"
                  >
                    <div class="event-date">
                      <span class="date"><?=indo_date($row['date']);?></span>
                    </div>
                    <div class="event-content">
                      <h4 class="event-title-2">
                        <a href="<?=site_url('acara/detail/'.$row['slug']);?>"><?=limit_text($row['title'],4);?></a>
                      </h4>
                      <p class="place">Tempat: <?=$row['place'];?></p>
                      <span class="time"><?=$row['time'];?></span>
                      <a href="<?=site_url('acara/detail/'.$row['slug']);?>" class="more"
                        >Selengkapnya <i class="fal fa-chevron-right"></i
                      ></a>
                    </div>
                  </div>
                </div>
              </div>
            <?php } ?>
        <?php } else { ?>
              <div class="col-lg-12 mt-30">
                <div class="alert alert-danger" role="alert" style="width: 100%;">
                  Data belum tersedia
                </div>
              </div>
        <?php } ?> 
        </div>
        <div class="row">
          <div class="col mt-30">
            <a href="<?=site_url('acara');?>" class="main-btn">Lebih Banyak</a>
          </div>
        </div>
      </div>
    </section>

    <!--====== Event Ends ======-->

    <!--====== Testimonial Start ======-->

    <section class="testimonials-area">
      <div class="container">
        <div class="row">
          <div class="col-lg-6">
            <div class="testimonial-wrapper-2 mt-40">
              <div class="section-title-2">
                <h2 class="title">
                  Testimoni <br />
                  Alumni
                </h2>
                <span class="line"></span>
              </div>

              <div class="testimonials-content">
                <div class="single-testimonial-content">
                  <div class="content-text">
                    <i class="fas fa-quote-right"></i>
                    <p>
                      SMP ISLAM UNGARAN membentuk saya menjadi generasi milenial
                      yang memiliki dasar IPTEK yang berkualitas serta didasari
                      dengan iman dan taqwa sebagai bekal menjadi dokter yang
                      paripurna dan berakhlak mulia.
                    </p>
                  </div>
                </div>
                <div class="single-testimonial-content">
                  <div class="content-text">
                    <i class="fas fa-quote-right"></i>
                    <p>
                      SMP ISLAM UNGARAN luar biasa, memberikan saya banyak pengalaman khususnya di bidang teknologi dengan bahasa asingnya yang dibutuhkan di dunia kerja saat ini.
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="testimonial-wrapper-2">
              <div class="testimonials-shape shape-1"></div>
              <div class="testimonials-shape shape-2"></div>

              <div class="testimonials-image">
                <div class="single-testimonial-image">
                  <img src="<?=base_url()?>src\main\images\testimonials-3.png" alt="" />

                  <div class="content-meta">
                    <p class="name">Jhon Doe</p>
                    <p class="designation">
                      Mahasiswa Fakultas Kedokteran UI
                    </p>
                  </div>
                </div>
                <div class="single-testimonial-image">
                  <img src="<?=base_url()?>src\main\images\testimonials-4.png" alt="" />

                  <div class="content-meta">
                    <p class="name">Jhon Doe</p>
                    <p class="designation">
                      Staff PT. Shopee Indonesia
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!--====== Testimonial Ends ======-->

  
