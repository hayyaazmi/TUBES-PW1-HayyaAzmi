<?php
    require_once('../model/Layout.php');
    $id        = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    $layoutObj = new Layout();
    $row       = $layoutObj->getById($id);
?>
<style>
    .layout-detail-wrap {
        max-width: 860px;
        margin: 24px auto;
        font-family: 'Poppins', sans-serif;
    }

    .layout-detail-card {
        background: #ffffff;
        border: 1px solid #f5dbe4;
        border-radius: 18px;
        box-shadow: 0 10px 28px rgba(138, 36, 76, 0.06);
        overflow: hidden;
    }

    .layout-detail-header {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 20px 24px;
        background: linear-gradient(135deg, #fff5f8 0%, #fce8ef 100%);
        border-bottom: 1px solid #f5dbe4;
    }

    .layout-detail-title {
        margin: 0;
        font-size: 1.2rem;
        font-weight: 600;
        color: #5c1d36;
    }

    .layout-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
    }

    .layout-table tr {
        border-bottom: 1px solid #f8e8ee;
    }

    .layout-table tr:last-child {
        border-bottom: none;
    }

    .layout-table tr:hover {
        background-color: #fff8fa;
    }

    .layout-table td {
        padding: 15px 24px;
        vertical-align: top;
        font-size: 0.92rem;
        line-height: 1.6;
    }

    .layout-label {
        width: 220px;
        white-space: nowrap;
        font-weight: 600;
        color: #7c2d4c;
    }

    .layout-label i {
        width: 18px;
        margin-right: 8px;
        color: #d6457a;
        text-align: center;
    }

    .layout-status {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 600;
        background: #e6f7ee;
        color: #1f7a4c;
    }

    .layout-status.is-off {
        background: #fde8ef;
        color: #b83263;
    }
</style>

<div class="layout-detail-wrap">
    <?php if (!$row): ?>
        <div class="layout-detail-card">
            <div class="layout-detail-header">
                <h3 class="layout-detail-title">Detail Layout</h3>
            </div>
            <div style="padding: 24px; color: #7c2d4c;">Data layout tidak ditemukan.</div>
        </div>
    <?php else: ?>
        <div class="layout-detail-card">
            <div class="layout-detail-header">
                <h3 class="layout-detail-title">Detail Layout</h3>
            </div>
            <table class="layout-table">
                <tbody>
                    <tr>
                        <td class="layout-label"><i class="fa fa-image"></i>Foto Layout</td>
                        <td>
                            <?php if (!empty($row['gambar'])): ?>
                                <img src="../img/layout/<?= rawurlencode(basename($row['gambar'])); ?>"
                                    alt="<?= htmlspecialchars($row['nama_layout']); ?>"
                                    style="max-width: 220px; border-radius: 12px; border: 1px solid #f2d3df;">
                            <?php else: ?>
                                <span class="text-muted">Tidak ada foto</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <td class="layout-label"><i class="fa fa-border-all"></i>Nama Layout</td>
                        <td><?= htmlspecialchars($row['nama_layout']); ?></td>
                    </tr>
                    <tr>
                        <td class="layout-label"><i class="fa fa-layer-group"></i>Muat Foto</td>
                        <td><?= (int) $row['jumlah_foto']; ?> Foto</td>
                    </tr>
                    <tr>
                        <td class="layout-label"><i class="fa fa-shapes"></i>Jenis Layout</td>
                        <td><?= htmlspecialchars($row['jenis_layout']); ?></td>
                    </tr>
                    <tr>
                        <td class="layout-label"><i class="fa fa-expand"></i>Orientasi</td>
                        <td><?= ucwords(htmlspecialchars($row['orientasi'])); ?></td>
                    </tr>
                    <tr>
                        <td class="layout-label"><i class="fa fa-align-left"></i>Deskripsi</td>
                        <td><?= nl2br(htmlspecialchars($row['deskripsi'])); ?></td>
                    </tr>
                    <tr>
                        <td class="layout-label"><i class="fa fa-check-circle"></i>Posting</td>
                        <td>
                            <span class="layout-status<?= ($row['posting'] !== 'ya') ? ' is-off' : ''; ?>">
                                <?= ucwords(htmlspecialchars($row['posting'])); ?>
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>