<?php
    require_once('../model/Layout.php');
    $layoutObj = new Layout();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nama_layout  = trim($_POST['nama_layout'] ?? '');
        $jumlah_foto  = (int) ($_POST['jumlah_foto'] ?? 1);
        $jenis_layout = trim($_POST['jenis_layout'] ?? '');
        $orientasi    = $_POST['orientasi'] ?? 'portrait';
        $deskripsi    = trim($_POST['deskripsi'] ?? '');
        $posting      = $_POST['posting'] ?? 'tidak';

        $upload = $layoutObj->uploadGambar($_FILES['gambar'] ?? []);
        $gambar = $upload['ok'] ? $upload['filename'] : '';

        $result = $layoutObj->insert($nama_layout, $jumlah_foto, $jenis_layout, $orientasi, $gambar, $deskripsi, $posting);
        $pesan  = $result ? 'sukses' : 'gagal';

        header('location: ../admin/dashboard.php?modul=layout&page=layout-daftar&pesan=' . $pesan);
        exit;
    }
?>
<div class="container-fluid">
    <div class="row">
        <div class="col">
            <h2 class="mt-4 mb-4"><i class="fas fa-plus-circle"></i> Tambah Layout</h2>
            <form action="<?= htmlspecialchars($_SERVER['REQUEST_URI']); ?>" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <div class="col-md-6">
                        <label for="nama_layout">Nama Layout</label>
                        <input type="text" name="nama_layout" id="nama_layout" class="form-control"
                            placeholder="contoh: Strip 4 Pose" required>
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-md-3">
                        <label for="jumlah_foto">Muat Berapa Foto</label>
                        <input type="number" name="jumlah_foto" id="jumlah_foto" class="form-control"
                            min="1" max="20" value="4" required>
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-md-6">
                        <label for="jenis_layout">Jenis Layout</label>
                        <input type="text" name="jenis_layout" id="jenis_layout" class="form-control"
                            placeholder="contoh: Strip, Grid, Polaroid" required>
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-md-4">
                        <label for="orientasi">Orientasi</label>
                        <select name="orientasi" id="orientasi" class="form-control">
                            <option value="portrait">Portrait</option>
                            <option value="landscape">Landscape</option>
                            <option value="square">Square</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-md-6">
                        <label for="gambar">Foto / Preview Layout</label>
                        <input type="file" name="gambar" id="gambar" class="form-control-file" accept=".jpg,.jpeg,.png,.webp">
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-md-12">
                        <label for="deskripsi">Deskripsi Layout</label>
                        <textarea name="deskripsi" id="deskripsi" class="form-control" rows="3"
                            placeholder="masukan deskripsi layout"></textarea>
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-md-12">
                        <label for="posting">Posting</label><br>
                        <input type="radio" name="posting" value="tidak" checked> Tidak
                        <input type="radio" name="posting" value="ya" class="ml-3"> Ya
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-lg-12">
                        <button type="submit" name="simpan" class="btn btn-sm btn-info">
                            <i class="fa fa-save"></i> Simpan
                        </button>
                        <button type="reset" name="batal" class="btn btn-sm btn-warning">
                            <i class="fa fa-undo"></i> Batal
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<!--END container-fluid-->