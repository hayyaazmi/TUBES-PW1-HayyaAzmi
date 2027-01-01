<?php
require_once __DIR__ . '/../../model/Connection.php';
require_once __DIR__ . '/../../model/Musik.php';
if (file_exists(__DIR__ . '/../../model/Layout.php')) {
    require_once __DIR__ . '/../../model/Layout.php';
}

$jmlMusik  = 0;
$jmlLayout = 0;

$conn = (new Connection())->getConnection();

if ($conn && !$conn->connect_error) {
    $musikModel = new Musik();
    $jmlMusik = count($musikModel->getAll());

    if (class_exists('Layout')) {
        $layoutModel = new Layout();
        if (method_exists($layoutModel, 'getAll')) {
            $jmlLayout = count($layoutModel->getAll());
        } else {
            $res = $conn->query("SELECT COUNT(*) AS total FROM layout");
            if ($res) $jmlLayout = (int) ($res->fetch_assoc()['total'] ?? 0);
        }
    } else {
        $res = $conn->query("SELECT COUNT(*) AS total FROM layout");
        if ($res) $jmlLayout = (int) ($res->fetch_assoc()['total'] ?? 0);
    }
}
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
                            <div class="stat-number"><?= number_format($jmlMusik, 0, ',', '.'); ?></div>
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
                            <div class="stat-number"><?= number_format($jmlLayout, 0, ',', '.'); ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-th-large stat-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>