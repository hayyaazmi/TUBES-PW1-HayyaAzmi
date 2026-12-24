<?php
    require_once('../model/Musik.php');
    $id    = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    $musik = new Musik();
    $row   = $musik->getById($id);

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

    function hapusFileLamaMusikEdit(?string $filename, string $targetDir): void {
        $clean = basename(trim((string) $filename));
        if ($clean === '') {
            return;
        }
        $baseReal = realpath($targetDir);
        if ($baseReal === false) {
            return;
        }
        $fullPath = $baseReal . DIRECTORY_SEPARATOR . $clean;
        $realFile = realpath($fullPath);
        if ($realFile !== false && str_starts_with($realFile, $baseReal . DIRECTORY_SEPARATOR) && is_file($realFile)) {
            @unlink($realFile);
        }
    }

    function uploadMediaMusikEdit(array $file, string $targetDir, array $allowedExt, int $maxBytes): ?string {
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

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $row) {
        $tahun_rilis = (int) ($_POST['tahun_rilis'] ?? 0);
        $penyanyi    = trim($_POST['penyanyi'] ?? '');
        $judul       = trim($_POST['judul'] ?? '');
        $genre       = trim($_POST['genre'] ?? '');
        $deskripsi   = trim($_POST['deskripsi'] ?? '');
        $negara      = in_array($_POST['negara'] ?? '', $negaraList, true)
            ? $_POST['negara']
            : ($row['negara'] ?? 'Indonesia');
        $posting     = (strtolower(trim($_POST['posting'] ?? 'tidak')) === 'ya') ? 'ya' : 'tidak';

        $hapusCover = !empty($_POST['hapus_cover']);
        $hapusArtis = !empty($_POST['hapus_foto_artis']);
        $hapusAudio = !empty($_POST['hapus_audio']);

        $coverBaru = uploadMediaMusikEdit(
            $_FILES['cover'] ?? [],
            '../img/music/covers',
            ['jpg', 'jpeg', 'png', 'webp'],
            3 * 1024 * 1024
        );
        $artisBaru = uploadMediaMusikEdit(
            $_FILES['foto_artis'] ?? [],
            '../img/music/artists',
            ['jpg', 'jpeg', 'png', 'webp'],
            3 * 1024 * 1024
        );
        $audioBaru = uploadMediaMusikEdit(
            $_FILES['audio'] ?? [],
            '../audio/music',
            ['mp3', 'wav', 'ogg', 'm4a'],
            20 * 1024 * 1024
        );

        $cover      = $coverBaru ?? ($hapusCover ? null : ($row['cover'] ?? null));
        $foto_artis = $artisBaru ?? ($hapusArtis ? null : ($row['foto_artis'] ?? null));
        $audio      = $audioBaru ?? ($hapusAudio ? null : ($row['audio'] ?? null));

        $result = $musik->update(
            $id,
            $tahun_rilis,
            $penyanyi,
            $judul,
            $deskripsi,
            $genre,
            $negara,
            $cover,
            $foto_artis,
            $audio,
            $posting
        );

        if ($result) {
            if ($coverBaru !== null || $hapusCover) {
                hapusFileLamaMusikEdit($row['cover'] ?? null, '../img/music/covers');
            }
            if ($artisBaru !== null || $hapusArtis) {
                hapusFileLamaMusikEdit($row['foto_artis'] ?? null, '../img/music/artists');
            }
            if ($audioBaru !== null || $hapusAudio) {
                hapusFileLamaMusikEdit($row['audio'] ?? null, '../audio/music');
            }
        } else {
            if ($coverBaru !== null) hapusFileLamaMusikEdit($coverBaru, '../img/music/covers');
            if ($artisBaru !== null) hapusFileLamaMusikEdit($artisBaru, '../img/music/artists');
            if ($audioBaru !== null) hapusFileLamaMusikEdit($audioBaru, '../audio/music');
        }

        $pesan = $result ? 'edited' : 'gagal';

        header('location: ../admin/dashboard.php?modul=music&page=music-daftar&pesan=' . $pesan);
        exit;
    }

    $negaraAktif = $row['negara'] ?? 'Indonesia';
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
        justify-content: flex-start;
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
    }

    .media-preview-img {
        width: 76px;
        height: 76px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #c9dff4;
        margin-bottom: 10px;
        display: block;
    }

    .media-preview-img.is-circle {
        border-radius: 50%;
    }

    .media-audio-player {
        width: 100%;
        height: 36px;
        margin-bottom: 10px;
    }

    .media-footer-actions {
        margin-top: auto;
        padding-top: 10px;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
    }

    .media-btn-hapus {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 11px;
        border-radius: 9px;
        border: 1px solid #f5c2c2;
        background: #fdecec;
        color: #9b1c1c;
        font-size: 0.78rem;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.18s ease;
    }

    .media-btn-hapus:hover {
        background: #fbd5d5;
    }

    .media-btn-batal {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 11px;
        border-radius: 9px;
        border: 1px solid #c9dff4;
        background: #eef6fd;
        color: #244c6b;
        font-size: 0.78rem;
        font-weight: 600;
        cursor: pointer;
    }

    .media-pending-note {
        font-size: 0.78rem;
        color: #9b1c1c;
        font-weight: 500;
        line-height: 1.35;
    }

    .media-modal-backdrop {
        position: fixed;
        inset: 0;
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 18px;
        background: rgba(25, 55, 79, 0.45);
        backdrop-filter: blur(3px);
    }

    .media-modal-backdrop.is-open {
        display: flex;
    }

    .media-modal-card {
        width: 100%;
        max-width: 400px;
        background: #ffffff;
        border: 1.5px solid #c9dff4;
        border-radius: 18px;
        padding: 20px;
        box-shadow: 0 20px 44px rgba(25, 55, 79, 0.22);
    }

    .media-modal-card h4 {
        margin: 0 0 8px;
        font-size: 1.02rem;
        font-weight: 700;
        color: #244c6b;
    }

    .media-modal-card p {
        margin: 0 0 18px;
        font-size: 0.88rem;
        color: #4f6d88;
        line-height: 1.5;
    }

    .media-modal-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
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
        padding-top: 8px;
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
        transition: background-color 0.2s ease;
    }

    .btn-save-blue:hover {
        background: #19374f;
    }

    .btn-reset-blue {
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
        transition: background-color 0.2s ease;
    }

    .btn-reset-blue:hover {
        background: #d8e9f8;
    }
</style>

<div class="form-page-wrap">
    <div class="form-page-card">
        <div class="form-page-header">
            <h3 class="form-page-title"><i class="fas fa-edit"></i> Edit Musik</h3>
        </div>

        <div class="form-page-body">
            <?php if (!$row): ?>
                <div class="alert alert-blue mb-0" role="alert">
                    Data musik tidak ditemukan.
                </div>
            <?php else: ?>
                <form action="<?= htmlspecialchars($_SERVER['REQUEST_URI']); ?>" method="post" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6 form-group-blue">
                            <label for="judul" class="form-label-blue">Judul Musik</label>
                            <input type="text" name="judul" id="judul" class="form-control-blue"
                                placeholder="masukan judul musik" value="<?= htmlspecialchars($row['judul']); ?>" required>
                        </div>

                        <div class="col-md-6 form-group-blue">
                            <label for="penyanyi" class="form-label-blue">Nama Penyanyi</label>
                            <input type="text" name="penyanyi" id="penyanyi" class="form-control-blue"
                                placeholder="masukan nama penyanyi" value="<?= htmlspecialchars($row['penyanyi']); ?>" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3 form-group-blue">
                            <label for="tahun_rilis" class="form-label-blue">Tahun Rilis</label>
                            <input type="number" name="tahun_rilis" id="tahun_rilis" class="form-control-blue"
                                value="<?= htmlspecialchars((string) $row['tahun_rilis']); ?>" required>
                        </div>

                        <div class="col-md-4 form-group-blue">
                            <label for="negara" class="form-label-blue">Negara</label>
                            <select name="negara" id="negara" class="form-control-blue" required>
                                <?php foreach ($negaraList as $ngr): ?>
                                    <option value="<?= htmlspecialchars($ngr); ?>" <?= ($negaraAktif === $ngr) ? 'selected' : ''; ?>>
                                        <?= htmlspecialchars($ngr); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-5 form-group-blue">
                            <label for="genre" class="form-label-blue">Genre</label>
                            <input type="text" name="genre" id="genre" class="form-control-blue"
                                placeholder="masukan genre musik" value="<?= htmlspecialchars($row['genre']); ?>">
                        </div>
                    </div>

                    <div class="form-group-blue">
                        <label for="deskripsi" class="form-label-blue">Deskripsi Musik</label>
                        <textarea name="deskripsi" id="deskripsi" class="form-control-blue" rows="3"><?= htmlspecialchars($row['deskripsi']); ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-4 form-group-blue">
                            <div class="media-box-blue" data-media-slot="cover">
                                <label for="cover" class="form-label-blue">Cover Album</label>
                                <?php if (!empty($row['cover'])): ?>
                                    <img src="../img/music/covers/<?= htmlspecialchars($row['cover']); ?>"
                                         alt="Cover <?= htmlspecialchars($row['judul']); ?>" class="media-preview-img" data-media-preview>
                                <?php endif; ?>
                                <input type="file" name="cover" id="cover" class="form-control-file" accept=".jpg,.jpeg,.png,.webp">
                                <input type="hidden" name="hapus_cover" value="0" data-media-flag>
                                <?php if (!empty($row['cover'])): ?>
                                    <div class="media-footer-actions">
                                        <button type="button" class="media-btn-hapus" data-open-delete="cover" data-media-label="cover album">
                                            <i class="fa fa-trash"></i> Hapus Cover
                                        </button>
                                        <button type="button" class="media-btn-batal" data-undo-delete="cover" style="display:none;">
                                            Batal Hapus
                                        </button>
                                        <div class="media-pending-note" data-pending-note style="display:none;">Akan dihapus saat disimpan.</div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="col-md-4 form-group-blue">
                            <div class="media-box-blue" data-media-slot="foto_artis">
                                <label for="foto_artis" class="form-label-blue">Foto Artis</label>
                                <?php if (!empty($row['foto_artis'])): ?>
                                    <img src="../img/music/artists/<?= htmlspecialchars($row['foto_artis']); ?>"
                                         alt="Foto <?= htmlspecialchars($row['penyanyi']); ?>" class="media-preview-img is-circle" data-media-preview>
                                <?php endif; ?>
                                <input type="file" name="foto_artis" id="foto_artis" class="form-control-file" accept=".jpg,.jpeg,.png,.webp">
                                <input type="hidden" name="hapus_foto_artis" value="0" data-media-flag>
                                <?php if (!empty($row['foto_artis'])): ?>
                                    <div class="media-footer-actions">
                                        <button type="button" class="media-btn-hapus" data-open-delete="foto_artis" data-media-label="foto artis">
                                            <i class="fa fa-trash"></i> Hapus Foto Artis
                                        </button>
                                        <button type="button" class="media-btn-batal" data-undo-delete="foto_artis" style="display:none;">
                                            Batal Hapus
                                        </button>
                                        <div class="media-pending-note" data-pending-note style="display:none;">Akan dihapus saat disimpan.</div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="col-md-4 form-group-blue">
                            <div class="media-box-blue" data-media-slot="audio">
                                <label for="audio" class="form-label-blue">Audio</label>
                                <?php if (!empty($row['audio'])): ?>
                                    <audio controls preload="none" class="media-audio-player" data-media-preview
                                           src="../audio/music/<?= htmlspecialchars($row['audio']); ?>"></audio>
                                <?php endif; ?>
                                <input type="file" name="audio" id="audio" class="form-control-file" accept=".mp3,.wav,.ogg,.m4a">
                                <input type="hidden" name="hapus_audio" value="0" data-media-flag>
                                <?php if (!empty($row['audio'])): ?>
                                    <div class="media-footer-actions">
                                        <button type="button" class="media-btn-hapus" data-open-delete="audio" data-media-label="audio">
                                            <i class="fa fa-trash"></i> Hapus Audio
                                        </button>
                                        <button type="button" class="media-btn-batal" data-undo-delete="audio" style="display:none;">
                                            Batal Hapus
                                        </button>
                                        <div class="media-pending-note" data-pending-note style="display:none;">Akan dihapus saat disimpan.</div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="form-group-blue mb-0">
                        <label class="form-label-blue">Posting</label>
                        <div class="radio-group-blue">
                            <label class="radio-pill-blue">
                                <input type="radio" name="posting" value="tidak" <?= ($row['posting'] === 'tidak') ? 'checked' : ''; ?>>
                                Tidak
                            </label>
                            <label class="radio-pill-blue">
                                <input type="radio" name="posting" value="ya" <?= ($row['posting'] === 'ya') ? 'checked' : ''; ?>>
                                Ya
                            </label>
                        </div>
                    </div>

                    <div class="form-actions-blue">
                        <button type="submit" name="simpan" class="btn-save-blue">
                            <i class="fa fa-save"></i> Simpan
                        </button>
                        <a href="dashboard.php?modul=music&page=music-daftar" class="btn-reset-blue">
                            <i class="fa fa-undo"></i> Batal
                        </a>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="media-modal-backdrop" id="mediaDeleteModal" aria-hidden="true">
    <div class="media-modal-card" role="dialog" aria-modal="true" aria-labelledby="mediaDeleteTitle">
        <h4 id="mediaDeleteTitle">Konfirmasi Hapus</h4>
        <p id="mediaDeleteText">Apakah Anda yakin ingin menghapus media ini?</p>
        <div class="media-modal-actions">
            <button type="button" class="btn-reset-blue" id="mediaDeleteCancel">Batal</button>
            <button type="button" class="media-btn-hapus" id="mediaDeleteConfirm">Ya, Hapus</button>
        </div>
    </div>
</div>

<script>
    (function () {
        const modal = document.getElementById('mediaDeleteModal');
        const textEl = document.getElementById('mediaDeleteText');
        const btnCancel = document.getElementById('mediaDeleteCancel');
        const btnConfirm = document.getElementById('mediaDeleteConfirm');
        let activeSlot = null;

        document.querySelectorAll('[data-open-delete]').forEach((btn) => {
            btn.addEventListener('click', () => {
                activeSlot = btn.getAttribute('data-open-delete');
                const label = btn.getAttribute('data-media-label') || 'file ini';
                textEl.textContent = 'Apakah Anda yakin ingin menghapus ' + label + '? Perubahan diterapkan saat tombol Simpan diklik.';
                modal.classList.add('is-open');
                modal.setAttribute('aria-hidden', 'false');
            });
        });

        function closeModal() {
            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');
            activeSlot = null;
        }

        btnCancel?.addEventListener('click', closeModal);
        modal?.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });

        btnConfirm?.addEventListener('click', () => {
            if (!activeSlot) return;
            const slot = document.querySelector('[data-media-slot="' + activeSlot + '"]');
            if (slot) {
                const flag = slot.querySelector('[data-media-flag]');
                const preview = slot.querySelector('[data-media-preview]');
                const delBtn = slot.querySelector('[data-open-delete]');
                const undoBtn = slot.querySelector('[data-undo-delete]');
                const note = slot.querySelector('[data-pending-note]');
                const fileInput = slot.querySelector('input[type="file"]');

                if (flag) flag.value = '1';
                if (fileInput) fileInput.value = '';
                if (preview) preview.style.display = 'none';
                if (delBtn) delBtn.style.display = 'none';
                if (undoBtn) undoBtn.style.display = 'inline-flex';
                if (note) note.style.display = 'block';
            }
            closeModal();
        });

        document.querySelectorAll('[data-undo-delete]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const slotName = btn.getAttribute('data-undo-delete');
                const slot = document.querySelector('[data-media-slot="' + slotName + '"]');
                if (!slot) return;

                const flag = slot.querySelector('[data-media-flag]');
                const preview = slot.querySelector('[data-media-preview]');
                const delBtn = slot.querySelector('[data-open-delete]');
                const note = slot.querySelector('[data-pending-note]');

                if (flag) flag.value = '0';
                if (preview) preview.style.display = '';
                if (delBtn) delBtn.style.display = 'inline-flex';
                if (note) note.style.display = 'none';
                btn.style.display = 'none';
            });
        });

        document.querySelectorAll('[data-media-slot] input[type="file"]').forEach((input) => {
            input.addEventListener('change', () => {
                if (!input.files || !input.files.length) return;
                const slot = input.closest('[data-media-slot]');
                if (!slot) return;
                const flag = slot.querySelector('[data-media-flag]');
                const note = slot.querySelector('[data-pending-note]');
                const undoBtn = slot.querySelector('[data-undo-delete]');
                const delBtn = slot.querySelector('[data-open-delete]');
                if (flag) flag.value = '0';
                if (note) note.style.display = 'none';
                if (undoBtn) undoBtn.style.display = 'none';
                if (delBtn) delBtn.style.display = 'inline-flex';
            });
        });
    })();
</script>