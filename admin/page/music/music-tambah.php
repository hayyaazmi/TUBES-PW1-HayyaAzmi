<?php
    require_once('../model/Musik.php');
    $musik = new Musik();

    if($_SERVER['REQUEST_METHOD']=='POST'){

        $tahun_rilis = $_POST['tahun_rilis'];
        $penyanyi = $_POST['penyanyi'];
        $judul = $_POST['judul'];
        $deskripsi = $_POST['deskripsi'];
        $genre = $_POST['genre'];
        $posting = $_POST['posting'];

        $result = $musik->insert($tahun_rilis, $penyanyi, $judul, $deskripsi, $genre, $posting);
        if($result){
            $pesan = 'sukses';
        }else{
            $pesan = 'gagal';
        }
        header('location: ../admin/dashboard.php?modul=music&page=music-daftar&pesan='.$pesan);
        exit;
    }
?>
<div class="container-fluid">
    <div class="row">
        <div class="col">
            <h2 class="mt-4 mb-4"><i class="fas fa-plus-circle"></i> Tambah Musik</h2>
            <form action="<?=$_SERVER['REQUEST_URI']; ?>" method="post">
                <div class="form-group">
                    <div class="col-md-3">
                        <label for="tahun_rilis">Tahun Rilis</label>
                        <input type="number" name="tahun_rilis" id="tahun_rilis" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-md-6">
                        <label for="penyanyi">Nama Penyanyi</label>
                        <input type="text" name="penyanyi" class="form-control"
                            placeholder="masukan nama penyanyi">
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-md-12">
                        <label for="judul">Judul Musik</label>
                        <input type="text" name="judul" class="form-control" placeholder="masukan judul musik">
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-md-12">
                        <label for="deskripsi">Deskripsi Artikel</label>
                        <textarea name="deskripsi" class="form-control" row="3"></textarea>
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-md-12">
                        <label for="genre">Genre</label>
                        <input type="text" name="genre" class="form-control" placeholder="masukan genre musik">
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-lg-12">
                        <button type="submit" name="simpan" class="btn btn-sm btn-info"><i class="fa fa-save"></i>
                            Simpan</button>
                        <button type="reset" name="batal" class="btn btn-sm btn-warning"><i class="fa fa-undo"></i>
                            Batal</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<!--END container-fluid-->