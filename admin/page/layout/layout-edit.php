<?php
    require_once('../model/Layout.php');
    $id        = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    $layoutObj = new Layout();
    $row       = $layoutObj->getById($id);

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $row) {
        $nama_layout  = trim($_POST['nama_layout'] ?? '');
        $jumlah_foto  = (int) ($_POST['jumlah_foto'] ?? 1);
        $jenis_layout = trim($_POST['jenis_layout'] ?? '');
        $orientasi    = $_POST['orientasi'] ?? 'portrait';
        $deskripsi    = trim($_POST['deskripsi'] ?? '');
        $posting      = strtolower(trim($_POST['posting'] ?? 'tidak'));
        $posting      = ($posting === 'ya') ? 'ya' : 'tidak';

        $gambar = $row['gambar'] ?? '';
        $upload = $layoutObj->uploadGambar($_FILES['gambar'] ?? []);
        if ($upload['ok'] && $upload['filename'] !== '') {
            if (!empty($gambar)) {
                $oldPath = __DIR__ . '/../../img/layout/' . basename($gambar);
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }
            $gambar = $upload['filename'];
        }

        $result = $layoutObj->update($id, $nama_layout, $jumlah_foto, $jenis_layout, $orientasi, $gambar, $deskripsi, $posting);
        $pesan  = $result ? 'edited' : 'gagal';

        header('location: ../admin/dashboard.php?modul=layout&page=layout-daftar&pesan=' . $pesan);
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
        border: 1px solid #f5dbe4;
        border-radius: 18px;
        box-shadow: 0 10px 28px rgba(138, 36, 76, 0.06);
        overflow: hidden;
    }

    .form-page-header {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-start;
        align-items: center;
        gap: 14px;
        padding: 20px 24px;
        background: linear-gradient(135deg, #fff5f8 0%, #fce8ef 100%);
        border-bottom: 1px solid #f5dbe4;
    }

    .form-page-title {
        margin: 0;
        font-size: 1.2rem;
        font-weight: 600;
        color: #5c1d36;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .form-page-body {
        padding: 24px;
    }

    .form-group-pink {
        margin-bottom: 18px;
    }

    .form-label-pink {
        display: block;
        margin-bottom: 7px;
        font-size: 0.88rem;
        font-weight: 600;
        color: #7c2d4c;
    }

    .form-control-pink {
        width: 100%;
        padding: 10px 14px;
        font-size: 0.9rem;
        color: #2f2a2d;
        background-color: #fffdfd;
        border: 1px solid #ebd0da;
        border-radius: 11px;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .form-control-pink:focus {
        outline: none;
        background-color: #ffffff;
        border-color: #d6457a;
        box-shadow: 0 0 0 3px rgba(214, 69, 122, 0.12);
    }

    textarea.form-control-pink {
        min-height: 110px;
        resize: vertical;
        line-height: 1.6;
    }

    .preview-box-pink {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        padding: 10px 12px;
        margin-bottom: 10px;
        border-radius: 12px;
        border: 1px solid #f2d3df;
        background: #fff8fa;
    }

    .preview-box-pink img {
        width: 84px;
        height: 84px;
        object-fit: cover;
        border-radius: 9px;
        border: 1px solid #ecc7d5;
    }

    .radio-group-pink {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .radio-pill-pink {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        border-radius: 999px;
        border: 1px solid #ebd0da;
        background: #fff8fa;
        color: #5c1d36;
        font-size: 0.86rem;
        font-weight: 500;
        cursor: pointer;
        margin: 0;
    }

    .radio-pill-pink input[type="radio"] {
        accent-color: #d6457a;
        margin: 0;
    }

    .form-actions-pink {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        padding-top: 8px;
        border-top: 1px solid #f8e8ee;
        margin-top: 22px;
    }

    .btn-save-pink {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 18px;
        border: none;
        border-radius: 11px;
        background: #d6457a;
        color: #ffffff;
        font-size: 0.88rem;
        font-weight: 500;
        cursor: pointer;
        transition: background-color 0.2s ease;
    }

    .btn-save-pink:hover {
        background: #be3568;
    }

    .btn-reset-pink {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 18px;
        border: 1px solid #e7c2d0;
        border-radius: 11px;
        background: #fff5f8;
        color: #6d2c46;
        font-size: 0.88rem;
        font-weight: 500;
        cursor: pointer;
        transition: background-color 0.2s ease;
    }

    .btn-reset-pink:hover {
        background: #fce7ee;
    }
</style>

<div class="form-page-wrap">
    <div class="form-page-card">
        <div class="form-page-header">
            <h3 class="form-page-title"><i class="fas fa-edit"></i> Edit Layout</h3>
        </div>

        <div class="form-page-body">
            <?php if (!$row): ?>
                <div class="alert alert-pink mb-0" role="alert">
                    Data layout tidak ditemukan.
                </div>
            <?php else: ?>
                <form action="<?= htmlspecialchars($_SERVER['REQUEST_URI']); ?>" method="post" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6 form-group-pink">
                            <label for="nama_layout" class="form-label-pink">Nama Layout</label>
                            <input type="text" name="nama_layout" id="nama_layout" class="form-control-pink"
                                value="<?= htmlspecialchars($row['nama_layout']); ?>" required>
                        </div>

                        <div class="col-md-3 form-group-pink">
                            <label for="jumlah_foto" class="form-label-pink">Muat Berapa Foto</label>
                            <input type="number" name="jumlah_foto" id="jumlah_foto" class="form-control-pink"
                                min="1" max="20" value="<?= (int) $row['jumlah_foto']; ?>" required>
                        </div>

                        <div class="col-md-3 form-group-pink">
                            <label for="orientasi" class="form-label-pink">Orientasi</label>
                            <select name="orientasi" id="orientasi" class="form-control-pink">
                                <option value="portrait" <?= ($row['orientasi'] === 'portrait') ? 'selected' : ''; ?>>Portrait</option>
                                <option value="landscape" <?= ($row['orientasi'] === 'landscape') ? 'selected' : ''; ?>>Landscape</option>
                                <option value="square" <?= ($row['orientasi'] === 'square') ? 'selected' : ''; ?>>Square</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group-pink">
                            <label for="jenis_layout" class="form-label-pink">Jenis Layout</label>
                            <input type="text" name="jenis_layout" id="jenis_layout" class="form-control-pink"
                                value="<?= htmlspecialchars($row['jenis_layout']); ?>" required>
                        </div>

                        <div class="col-md-6 form-group-pink">
                            <label for="gambar" class="form-label-pink">Foto / Preview Layout</label>
                            <?php if (!empty($row['gambar'])): ?>
                                <div class="preview-box-pink">
                                    <img src="../img/layout/<?= rawurlencode(basename($row['gambar'])); ?>"
                                        alt="<?= htmlspecialchars($row['nama_layout']); ?>">
                                    <span style="font-size: 0.8rem; color: #7c2d4c;">Foto saat ini</span>
                                </div>
                            <?php endif; ?>
                            <input type="file" name="gambar" id="gambar" class="form-control-file" accept=".jpg,.jpeg,.png,.webp">
                            <small class="form-text text-muted">Kosongkan jika tidak ingin mengganti foto.</small>
                        </div>
                    </div>

                    <div class="form-group-pink">
                        <label for="deskripsi" class="form-label-pink">Deskripsi Layout</label>
                        <textarea name="deskripsi" id="deskripsi" class="form-control-pink" rows="3"><?= htmlspecialchars($row['deskripsi']); ?></textarea>
                    </div>

                    <div class="form-group-pink mb-0">
                        <label class="form-label-pink">Posting</label>
                        <div class="radio-group-pink">
                            <label class="radio-pill-pink">
                                <input type="radio" name="posting" value="tidak" <?= ($row['posting'] === 'tidak') ? 'checked' : ''; ?>>
                                Tidak
                            </label>
                            <label class="radio-pill-pink">
                                <input type="radio" name="posting" value="ya" <?= ($row['posting'] === 'ya') ? 'checked' : ''; ?>>
                                Ya
                            </label>
                        </div>
                    </div>

                    <div class="form-actions-pink">
                        <button type="submit" name="simpan" class="btn-save-pink">
                            <i class="fa fa-save"></i> Simpan
                        </button>
                        <button type="reset" name="batal" class="btn-reset-pink">
                            <i class="fa fa-undo"></i> Batal
                        </button>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>