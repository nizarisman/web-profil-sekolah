    <!--====== Page Banner Start ======-->

    <section class="page-banner">
      <div
        class="page-banner-bg bg_cover"
        style="background-image: url(<?=base_url()?>src/main/images/page-banner.jpeg)"
      >
        <div class="container">
          <div class="banner-content text-center">
            <h2 class="title">Tenaga Kependidikan</h2>
          </div>
        </div>
      </div>
    </section>

    <!--====== Page Banner Ends ======-->

    <!--====== Teachers Start ======-->

    <section class="teachers-page mb-5">
        <div class="container">
            <div class="row teachers-row">
              <?php if (count($teacher)>0) { ?>
                <?php foreach ($teacher as $row) {?>
                  <div class="col-md-4 col-sm-6 teachers-col">
                      <div class="single-teacher mt-80 text-center">
                          <div class="teacher-social">
                              <ul class="social">
                                  <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                  <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                  <li><a href="https://www.instagram.com/nizarismanapriansyah/"><i class="fab fa-instagram"></i></a></li>
                                  <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                              </ul>
                          </div>
                          <div class="teacher-image">
                              <a href="<?=site_url('guru/detail/'.$row['id']);?>">
                                  <img src="<?=base_url()?>src/img/teacher/<?=$row['picture'];?>" alt="teacher">
                              </a>
                          </div>
                          <div class="teacher-content">
                              <h4 class="name"><a href="<?=site_url('guru/detail/'.$row['id']);?>"><?=$row['nama'];?></a></h4>
                              <span class="designation"><?=$row['jabatan'];?></span>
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
              <div class="mt-5">
                  <?php echo $pagination; ?>
              </div>
            </div>
        </div>
    </section>

    <!--====== Teachers Ends ======-->