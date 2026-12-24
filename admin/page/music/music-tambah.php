<?php
    require_once('../model/Musik.php');
    $musik = new Musik();

    $negaraList = [
        'United Kingdom',
        'United States',
        'Japan',
        'South Korea',
        'Philippines',
        'India',
        'Indonesia',
        'Italy',
        'Russia',
    ];

    function uploadMediaMusik(array $file, string $targetDir, array $allowedExt, int $maxBytes): ?string {
        if (empty($file['name']) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK || ($file['size'] ?? 0) > $maxBytes) {
            return null;
        }
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExt, true)) {
            return null;
        }
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0775, true);
        }
        $filename = uniqid('trk_', true) . '.' . $ext;
        if (move_uploaded_file($file['tmp_name'], rtrim($targetDir, '/') . '/' . $filename)) {
            return $filename;
        }
        return null;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $tahun_rilis = (int) ($_POST['tahun_rilis'] ?? 0);
        $penyanyi    = trim($_POST['penyanyi'] ?? '');
        $judul       = trim($_POST['judul'] ?? '');
        $deskripsi   = trim($_POST['deskripsi'] ?? '');
        $genre       = trim($_POST['genre'] ?? '');
        $negara      = in_array($_POST['negara'] ?? '', $negaraList, true) ? $_POST['negara'] : 'Indonesia';
        $posting     = (($_POST['posting'] ?? 'tidak') === 'ya') ? 'ya' : 'tidak';

        $cover      = uploadMediaMusik($_FILES['cover'] ?? [], '../img/music/covers', ['jpg', 'jpeg', 'png', 'webp'], 3 * 1024 * 1024);
        $foto_artis = uploadMediaMusik($_FILES['foto_artis'] ?? [], '../img/music/artists', ['jpg', 'jpeg', 'png', 'webp'], 3 * 1024 * 1024);
        $audio      = uploadMediaMusik($_FILES['audio'] ?? [], '../audio/music', ['mp3', 'wav', 'ogg', 'm4a'], 20 * 1024 * 1024);

        $result = $musik->insert($tahun_rilis, $penyanyi, $judul, $deskripsi, $genre, $negara, $cover, $foto_artis, $audio, $posting);
        $pesan  = $result ? 'sukses' : 'gagal';

        header('location: ../admin/dashboard.php?modul=music&page=music-daftar&pesan=' . $pesan);
        exit;
    }
?>
<style>
    .form-page-wrap {
        max-width: 860px;
        margin: 24px auto;
        font-family: 'Poppins', sans-serif;
    }

    .form-page-card {
        background: #ffffff;
        border: 1px solid #c9dff4;
        border-radius: 18px;
        box-shadow: 0 10px 28px rgba(36, 76, 107, 0.08);
        overflow: hidden;
    }

    .form-page-header {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        padding: 20px 24px;
        background: linear-gradient(135deg, #f5faff 0%, #e5f1fb 100%);
        border-bottom: 1px solid #c9dff4;
    }

    .form-page-title {
        margin: 0;
        font-size: 1.2rem;
        font-weight: 600;
        color: #203c54;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .form-page-body {
        padding: 24px;
    }

    .form-group-blue {
        margin-bottom: 18px;
    }

    .form-label-blue {
        display: block;
        margin-bottom: 7px;
        font-size: 0.88rem;
        font-weight: 600;
        color: #244c6b;
    }

    .form-control-blue {
        width: 100%;
        padding: 10px 14px;
        font-size: 0.9rem;
        color: #203c54;
        background-color: #f9fcff;
        border: 1px solid #c9dff4;
        border-radius: 11px;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .form-control-blue:focus {
        outline: none;
        background-color: #ffffff;
        border-color: #3b74a1;
        box-shadow: 0 0 0 3px rgba(59, 116, 161, 0.14);
    }

    textarea.form-control-blue {
        min-height: 110px;
        resize: vertical;
        line-height: 1.6;
    }

    .media-box-blue {
        height: 100%;
        padding: 14px;
        border: 1px solid #c9dff4;
        border-radius: 14px;
        background: #f9fcff;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .media-hint-blue {
        font-size: 0.78rem;
        color: #4f6d88;
        margin: 0;
    }

    .radio-group-blue {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .radio-pill-blue {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        border-radius: 999px;
        border: 1px solid #c9dff4;
        background: #f2f8fd;
        color: #203c54;
        font-size: 0.86rem;
        font-weight: 500;
        cursor: pointer;
        margin: 0;
    }

    .radio-pill-blue input[type="radio"] {
        accent-color: #244c6b;
        margin: 0;
    }

    .form-actions-blue {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        padding-top: 16px;
        border-top: 1px solid #e4eff8;
        margin-top: 22px;
    }

    .btn-save-blue {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 18px;
        border: none;
        border-radius: 11px;
        background: #244c6b;
        color: #ffffff;
        font-size: 0.88rem;
        font-weight: 500;
        cursor: pointer;
        text-decoration: none;
        transition: background-color 0.2s ease;
    }

    .btn-save-blue:hover {
        background: #19374f;
        color: #ffffff;
        text-decoration: none;
    }

    .btn-cancel-blue {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 18px;
        border: 1px solid #c9dff4;
        border-radius: 11px;
        background: #eef6fd;
        color: #244c6b;
        font-size: 0.88rem;
        font-weight: 500;
        cursor: pointer;
        text-decoration: none;
        transition: background-color 0.2s ease;
    }

    .btn-cancel-blue:hover {
        background: #d8e9f8;
        color: #19374f;
        text-decoration: none;
    }
</style>

<div class="form-page-wrap">
    <div class="form-page-card">
        <div class="form-page-header">
            <h3 class="form-page-title"><i class="fas fa-plus-circle"></i> Tambah Musik</h3>
            <a href="dashboard.php?modul=music&page=music-daftar" class="btn-cancel-blue">
                <i class="fa fa-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="form-page-body">
            <form action="<?= htmlspecialchars($_SERVER['REQUEST_URI']); ?>" method="post" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-3 form-group-blue">
                        <label for="tahun_rilis" class="form-label-blue">Tahun Rilis</label>
                        <input type="number" name="tahun_rilis" id="tahun_rilis" class="form-control-blue"
                            placeholder="cth: 1998" required>
                    </div>
                    <div class="col-md-4 form-group-blue">
                        <label for="negara" class="form-label-blue">Negara</label>
                        <select name="negara" id="negara" class="form-control-blue" required>
                            <?php foreach ($negaraList as $ngr): ?>
                                <option value="<?= htmlspecialchars($ngr); ?>"><?= htmlspecialchars($ngr); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-5 form-group-blue">
                        <label for="genre" class="form-label-blue">Genre</label>
                        <input type="text" name="genre" id="genre" class="form-control-blue"
                            placeholder="masukan genre musik">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 form-group-blue">
                        <label for="penyanyi" class="form-label-blue">Nama Penyanyi</label>
                        <input type="text" name="penyanyi" id="penyanyi" class="form-control-blue"
                            placeholder="masukan nama penyanyi" required>
                    </div>
                    <div class="col-md-6 form-group-blue">
                        <label for="judul" class="form-label-blue">Judul Musik</label>
                        <input type="text" name="judul" id="judul" class="form-control-blue"
                            placeholder="masukan judul musik" required>
                    </div>
                </div>

                <div class="form-group-blue">
                    <label for="deskripsi" class="form-label-blue">Deskripsi Musik</label>
                    <textarea name="deskripsi" id="deskripsi" class="form-control-blue" rows="3"
                        placeholder="tulis cerita atau catatan singkat lagu..."></textarea>
                </div>

                <div class="row">
                    <div class="col-md-4 form-group-blue">
                        <div class="media-box-blue">
                            <label for="cover" class="form-label-blue mb-0">Cover Album</label>
                            <p class="media-hint-blue">JPG, PNG, WEBP · maks 3 MB</p>
                            <input type="file" name="cover" id="cover" class="form-control-file" accept=".jpg,.jpeg,.png,.webp">
                        </div>
                    </div>
                    <div class="col-md-4 form-group-blue">
                        <div class="media-box-blue">
                            <label for="foto_artis" class="form-label-blue mb-0">Foto Artis</label>
                            <p class="media-hint-blue">JPG, PNG, WEBP · maks 3 MB</p>
                            <input type="file" name="foto_artis" id="foto_artis" class="form-control-file" accept=".jpg,.jpeg,.png,.webp">
                        </div>
                    </div>
                    <div class="col-md-4 form-group-blue">
                        <div class="media-box-blue">
                            <label for="audio" class="form-label-blue mb-0">Audio</label>
                            <p class="media-hint-blue">MP3, WAV, OGG, M4A · maks 20 MB</p>
                            <input type="file" name="audio" id="audio" class="form-control-file" accept=".mp3,.wav,.ogg,.m4a">
                        </div>
                    </div>
                </div>

                <div class="form-group-blue mb-0">
                    <label class="form-label-blue">Posting</label>
                    <div class="radio-group-blue">
                        <label class="radio-pill-blue">
                            <input type="radio" name="posting" value="tidak" checked> Tidak
                        </label>
                        <label class="radio-pill-blue">
                            <input type="radio" name="posting" value="ya"> Ya
                        </label>
                    </div>
                </div>

                <div class="form-actions-blue">
                    <button type="submit" name="simpan" class="btn-save-blue">
                        <i class="fa fa-save"></i> Simpan
                    </button>
                    <a href="dashboard.php?modul=music&page=music-daftar" class="btn-cancel-blue">
                        <i class="fa fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>