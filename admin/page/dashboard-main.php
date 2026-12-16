<?php
// Ganti angka ini dengan hasil query database kalau sudah ada
$jmlMusik  = 0;
$jmlLayout = 0;
?>

<div class="container-fluid px-0">

    <div class="alert alert-pink alert-dismissible fade show" role="alert">
        <strong>Hi,</strong> Selamat Datang Admin
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card card-stat stat-maroon h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="stat-label">Music</div>
                            <div class="stat-number"><?= $jmlMusik; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-music stat-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card card-stat stat-rose h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="stat-label">Layout</div>
                            <div class="stat-number"><?= $jmlLayout; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-th-large stat-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--END row-->

</div>
<!--END container-fluid-->