<?php
    require_once('../model/Musik.php');
    $id = $_GET['id'];
    $musik = new Musik();

    $result = $musik->delete($id);
    if($result){
        $pesan = 'deleted';
    }else{
        $pesan = 'gagal';
    }
    header('location: ../admin/dashboard.php?modul=music&page=music-daftar&pesan='.$pesan);
    exit;

?>