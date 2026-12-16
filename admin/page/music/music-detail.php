<?php
    require_once('../model/Musik.php');
    $id    = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    $musik = new Musik();
    $row   = $musik->getById($id);
?>
<style>
    .music-detail-wrap {
        max-width: 860px;
        margin: 24px auto;
        font-family: 'Poppins', sans-serif;
    }

    .music-detail-card {
        background: #ffffff;
        border: 1px solid #f5dbe4;
        border-radius: 18px;
        box-shadow: 0 10px 28px rgba(138, 36, 76, 0.06);
        overflow: hidden;
    }

    .music-detail-header {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 20px 24px;
        background: linear-gradient(135deg, #fff5f8 0%, #fce8ef 100%);
        border-bottom: 1px solid #f5dbe4;
    }

    .music-detail-title {
        margin: 0;
        font-size: 1.2rem;
        font-weight: 600;
        color: #5c1d36;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .music-detail-actions {
        display: flex;
        gap: 8px;
    }

    .music-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        border-radius: 10px;
        font-size: 0.85rem;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .music-btn-back {
        background: #ffffff;
        color: #6d2c46;
        border: 1px solid #ecc7d5;
    }

    .music-btn-back:hover {
        background: #fff0f5;
        color: #4a152a;
    }

    .music-btn-edit {
        background: #d6457a;
        color: #ffffff;
        border: 1px solid #d6457a;
    }

    .music-btn-edit:hover {
        background: #be3568;
        color: #ffffff;
    }

    .music-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
    }

    .music-table tr {
        border-bottom: 1px solid #f8e8ee;
        transition: background-color 0.18s ease;
    }

    .music-table tr:last-child {
        border-bottom: none;
    }

    .music-table tr:hover {
        background-color: #fff8fa;
    }

    .music-table td {
        padding: 15px 24px;
        vertical-align: top;
        font-size: 0.92rem;
        line-height: 1.6;
    }

    .music-label {
        width: 220px;
        white-space: nowrap;
        font-weight: 600;
        color: #7c2d4c;
    }

    .music-label i {
        width: 18px;
        margin-right: 8px;
        color: #d6457a;
        text-align: center;
    }

    .music-value {
        color: #2f2a2d;
    }

    .music-status {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 600;
        background: #e6f7ee;
        color: #1f7a4c;
    }

    .music-status.is-off {
        background: #fde8ef;
        color: #b83263;
    }

    @media (max-width: 640px) {
        .music-table td {
            display: block;
            width: 100%;
            padding: 8px 18px;
        }

        .music-label {
            padding-top: 14px;
            padding-bottom: 2px;
            white-space: normal;
        }

        .music-value {
            padding-bottom: 14px;
        }
    }
</style>

<div class="music-detail-wrap">
    <?php if (!$row): ?>
        <div class="music-detail-card">
            <div class="music-detail-header">
                <h3 class="music-detail-title"><i class="fa fa-music"></i> Detail Musik</h3>
                <!--
                <a href="dashboard.php?modul=music&page=music-daftar" class="music-btn music-btn-back">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                -->
            </div>
            <div style="padding: 24px; color: #7c2d4c;">
                Data musik tidak ditemukan.
            </div>
        </div>
    <?php else: ?>
        <div class="music-detail-card">
            <div class="music-detail-header">
                <h3 class="music-detail-title"><i class="fa fa-eye"></i> Detail Musik</h3>
                <!--
                <div class="music-detail-actions">
                    <a href="dashboard.php?modul=music&page=music-daftar" class="music-btn music-btn-back">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    <a href="dashboard.php?modul=music&page=music-edit&id=<?= (int) $row['id']; ?>" class="music-btn music-btn-edit">
                        <i class="fas fa-pen"></i> Edit
                    </a>
                </div>
                -->
            </div>

            <table class="music-table">
                <tbody>
                    <tr>
                        <td class="music-label"><i class="fa fa-music"></i>Judul</td>
                        <td class="music-value"><strong><?= htmlspecialchars($row['judul']); ?></strong></td>
                    </tr>
                    <tr>
                        <td class="music-label"><i class="fa fa-user"></i>Penyanyi</td>
                        <td class="music-value"><?= htmlspecialchars($row['penyanyi']); ?></td>
                    </tr>
                    <tr>
                        <td class="music-label"><i class="fa fa-calendar"></i>Tahun Rilis</td>
                        <td class="music-value"><?= htmlspecialchars((string) $row['tahun_rilis']); ?></td>
                    </tr>
                    <tr>
                        <td class="music-label"><i class="fa fa-guitar"></i>Genre</td>
                        <td class="music-value"><?= htmlspecialchars($row['genre']); ?></td>
                    </tr>
                    <tr>
                        <td class="music-label"><i class="fa fa-align-left"></i>Deskripsi Musik</td>
                        <td class="music-value"><?= nl2br(htmlspecialchars($row['deskripsi'])); ?></td>
                    </tr>
                    <tr>
                        <td class="music-label"><i class="fa fa-check-circle"></i>Posting</td>
                        <td class="music-value">
                            <span class="music-status<?= ($row['posting'] !== 'ya') ? ' is-off' : ''; ?>">
                                <?= ucwords(htmlspecialchars($row['posting'])); ?>
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>