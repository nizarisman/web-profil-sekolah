  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 text-dark">Dashboard</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Dashboard</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <div class="row">
          <div class="col-12">
            <div class="alert alert-info">
              <h5> 
                <?php

                date_default_timezone_set("Asia/Jakarta");

                $b = time();
                $hour = date("G",$b);

                if ($hour>=0 && $hour<=11){
                  echo '<i class="icon fas fa-cloud-sun"></i>';
                  echo " Selamat Pagi.. Administrator";
                } else if ($hour >=12 && $hour<=14){
                  echo '<i class="icon far fa-sun"></i>';
                  echo " Selamat Siang.. Administrator";
                } else if ($hour >=15 && $hour<=17){
                  echo '<i class="wi wi-day-cloudy-high"></i>';
                  echo " Selamat Sore.. Administrator";
                } else if ($hour >=17 && $hour<=18){
                  echo '<i class="icon fas fa-cloud"></i>';
                  echo " Selamat Petang.. Administrator";
                } else if ($hour >=19 && $hour<=23){
                  echo '<i class="icon fas fa-cloud-moon"></i>';
                  echo " Selamat Malam.. Administrator";
                }

                ?>

              </h5>
              Selamat Datang di Website SMP ISLAM UNGARAN
            </div>
          </div>
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>