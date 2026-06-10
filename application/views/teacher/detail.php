    <!--====== Page Banner Start ======-->

    <section class="page-banner">
      <div
        class="page-banner-bg bg_cover"
        style="background-image: url(<?=base_url()?>src/main/images/page-banner.jpg)"
      >
        <div class="container">
          <div class="banner-content text-center">
            <h2 class="title">Detail Guru</h2>
          </div>
        </div>
      </div>
    </section>

    <!--====== Page Banner Ends ======-->

    <!--====== Teacher Details Start ======-->

    <section class="teacher-details">
      <div class="container">
        <div class="row teachers-row justify-content-center">
          <div class="col-lg-5 col-md-6 col-sm-8 teachers-col">
            <div class="single-teacher-details mt-50 text-center">
              <div class="teacher-social">
                <ul class="social">
                  <li>
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                  </li>
                  <li>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                  </li>
                  <li>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                  </li>
                  <li>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                  </li>
                </ul>
              </div>
              <div class="teacher-image">
                <a href="teacher-details.html">
                  <img
                    src="<?=base_url()?>src/img/teacher/<?=$item['picture'];?>"
                    alt="teacher"
                  />
                </a>
              </div>
            </div>
          </div>
          <div class="col-lg-5 teachers-col">
            <div class="teacher-details-content mt-45">
              <h4 class="teacher-name"><?=$item['nama'];?></h4>
              <span class="designation"><?=$item['jabatan'];?></span> <br/>
              <span class="department"
                >SMP ISLAM UNGARAN</span
              >
              <p>
                
              </p>
              <ul class="teacher-contact">
                <li>
                  <strong>Email:</strong> <a href="#"><?=$item['email'];?></a>
                </li>
                <li><strong>Kontak:</strong> <a href="#"><?=$item['kontak'];?></a></li>
                <li><strong>Alamat:</strong> <a href="#"><?=$item['alamat'];?></a></li>
              </ul>
            </div>
          </div>
        </div>

        <div class="teacher-details-tab">
            <h2 class="title"><u>Riwayat Pendidikan</u></h2>
            <div class="row">
                <?php foreach ($edu as $row) {?>
                <div class="col-lg-4 col-sm-6">
                    <div class="single-content-tab">
                        <h4 class="title"><?=$row['jurusan'];?></h4>
                        <p><?=$row['perguruan'];?></p>
                        <p><?=$row['tahun'];?></p>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>

      </div>
    </section>

    <!--====== Teacher Details Ends ======-->