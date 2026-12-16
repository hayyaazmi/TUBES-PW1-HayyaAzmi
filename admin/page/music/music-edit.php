<?php
    require_once('../model/Musik.php');
    $id    = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    $musik = new Musik();
    $row   = $musik->getById($id);

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $row) {
        $tahun_rilis = (int) ($_POST['tahun_rilis'] ?? 0);
        $penyanyi    = trim($_POST['penyanyi'] ?? '');
        $judul       = trim($_POST['judul'] ?? '');
        $genre       = trim($_POST['genre'] ?? '');
        $deskripsi   = trim($_POST['deskripsi'] ?? '');
        $posting     = strtolower(trim($_POST['posting'] ?? 'tidak'));
        $posting     = ($posting === 'ya') ? 'ya' : 'tidak';

        $result = $musik->update($id, $tahun_rilis, $penyanyi, $judul, $deskripsi, $genre, $posting);
        $pesan  = $result ? 'edited' : 'gagal';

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
            <h3 class="form-page-title"><i class="fas fa-edit"></i> Edit Musik</h3>
        </div>

        <div class="form-page-body">
            <?php if (!$row): ?>
                <div class="alert alert-pink mb-0" role="alert">
                    Data musik tidak ditemukan.
                </div>
            <?php else: ?>
                <form action="<?= htmlspecialchars($_SERVER['REQUEST_URI']); ?>" method="post">
                    <div class="row">
                        <div class="col-md-6 form-group-pink">
                            <label for="judul" class="form-label-pink">Judul Musik</label>
                            <input type="text" name="judul" id="judul" class="form-control-pink"
                                placeholder="masukan judul musik" value="<?= htmlspecialchars($row['judul']); ?>" required>
                        </div>

                        <div class="col-md-6 form-group-pink">
                            <label for="penyanyi" class="form-label-pink">Nama Penyanyi</label>
                            <input type="text" name="penyanyi" id="penyanyi" class="form-control-pink"
                                placeholder="masukan nama penyanyi" value="<?= htmlspecialchars($row['penyanyi']); ?>" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 form-group-pink">
                            <label for="tahun_rilis" class="form-label-pink">Tahun Rilis</label>
                            <input type="number" name="tahun_rilis" id="tahun_rilis" class="form-control-pink"
                                value="<?= htmlspecialchars((string) $row['tahun_rilis']); ?>" required>
                        </div>

                        <div class="col-md-8 form-group-pink">
                            <label for="genre" class="form-label-pink">Genre</label>
                            <input type="text" name="genre" id="genre" class="form-control-pink"
                                placeholder="masukan genre musik" value="<?= htmlspecialchars($row['genre']); ?>">
                        </div>
                    </div>

                    <div class="form-group-pink">
                        <label for="deskripsi" class="form-label-pink">Deskripsi Musik</label>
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