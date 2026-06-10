    <!--====== Page Banner Start ======-->

    <section class="page-banner">
      <div
        class="page-banner-bg bg_cover"
        style="background-image: url(<?=base_url()?>src/main/images/page-banner.jpeg)"
      >
        <div class="container">
          <div class="banner-content text-center">
            <h2 class="title">Berita Terbaru</h2>
          </div>
        </div>
      </div>
    </section>

    <!--====== Page Banner Ends ======-->

    <!--====== Blog Start ======-->

    <section class="blog-page">
        <div class="container">
            <div class="row">
                <?php if (count($news)>0) { ?>
                    <?php foreach ($news as $row) {?> 
                    <div class="col-lg-4 col-md-6">
                        <div class="single-blog mt-30">
                            <div class="blog-image">
                                <a href="<?=site_url('berita/detail/'.$row['slug']);?>">
                                    <img src="<?=base_url()?>src/img/news/<?=$row['picture'];?>" alt="blog">
                                </a>
                            </div>
                            <div class="blog-content">
                                <ul class="meta">
                                    <li><a href="#"><?=indo_date($row['created_at'], true);?></a></li>
                                    <li><a href="#"><?=$row['author'];?></a></li>
                                </ul>
                                <h4 class="blog-title">
                                    <a href="<?=site_url('berita/detail/'.$row['slug']);?>">
                                        <?=limit_text($row['title'],5);?>
                                    </a>
                                </h4>
                                <a href="<?=site_url('berita/detail/'.$row['slug']);?>" class="more">Selengkapnya <i class="fal fa-chevron-right"></i></a>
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
            <div class="mt-5">
                <?php echo $pagination; ?>
            </div>
        </div>
    </section>

    <!--====== Blog Ends ======-->