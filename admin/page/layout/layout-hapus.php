<?php
    require_once('../model/Layout.php');
    $id        = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    $layoutObj = new Layout();

    $result = $layoutObj->delete($id);
    $pesan  = $result ? 'deleted' : 'gagal';

    header('location: ../admin/dashboard.php?modul=layout&page=layout-daftar&pesan=' . $pesan);
    exit;