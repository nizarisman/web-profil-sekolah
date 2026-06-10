    <script type="text/javascript" src="https://platform-api.sharethis.com/js/sharethis.js#property=60a49d7cc4f9540011c6381e&product=sticky-share-buttons" async="async"></script>
    <!--====== Page Banner Start ======-->

    <section class="page-banner">
      <div
        class="page-banner-bg bg_cover"
        style="background-image: url(<?=base_url()?>src/main/images/page-banner.jpg)"
      >
        <div class="container">
          <div class="banner-content text-center">
            <h2 class="title">Detail Berita</h2>
          </div>
        </div>
      </div>
    </section>

    <!--====== Page Banner Ends ======-->
    <!--====== Blog Details Start ======-->

    <section class="blog-details-page">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="blog-details-content">
                        <div class="details-content mt-50">
                            <img src="<?=base_url()?>src/img/news/<?=$item['picture'];?>" alt="">
                            <ul class="meta">
                                <li><a href="#"><?=indo_date($item['created_at'], true);?></a></li>
                                <li><a href="#"><?=$item['author'];?></a></li>
                            </ul>
                            <h3 class="title"><?=$item['title'];?></h3>

                            <?=$item['description'];?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="blog-sidebar right-sidebar pt-20">
                        <div class="blog-sidebar-post mt-30">
                            <div class="sidebar-title">
                                <h4 class="title">Berita Terbaru</h4>
                            </div>
                            <ul class="post-items">
                                <?php foreach ($news as $row) {?> 
                                <li>
                                    <div class="single-post">
                                        <div class="post-content">
                                            <h4 class="post-title">
                                                <a href="<?=site_url('berita/detail'.$row['slug']);?>">
                                                    <?=limit_text($row['title'],7);?>
                                                </a>
                                            </h4>
                                            <a href="<?=site_url('berita/detail/'.$row['slug']);?>" class="more">Selengkapnya <i class="fal fa-chevron-right"></i></a>
                                        </div>
                                    </div>
                                </li>
                                <?php } ?>
                            </ul>
                            <div class="sharethis-sticky-share-buttons"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--====== Blog Details Ends ======-->
    