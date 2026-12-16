<?php
    require_once('../model/Layout.php');
    $layoutObj = new Layout();
    $layouts   = $layoutObj->getAll();
?>
<style>
    .layout-list-wrap {
        max-width: 1180px;
        margin: 24px auto;
        font-family: 'Poppins', sans-serif;
    }

    .layout-list-card {
        background: #ffffff;
        border: 1px solid #f5dbe4;
        border-radius: 18px;
        box-shadow: 0 10px 28px rgba(138, 36, 76, 0.06);
        overflow: hidden;
    }

    .layout-list-header {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-start;
        align-items: center;
        gap: 16px;
        padding: 20px 24px;
        background: linear-gradient(135deg, #fff5f8 0%, #fce8ef 100%);
        border-bottom: 1px solid #f5dbe4;
    }

    .layout-btn-add {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 16px;
        border-radius: 11px;
        background: #d6457a;
        color: #ffffff;
        font-size: 0.86rem;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .layout-btn-add:hover {
        background: #be3568;
        color: #ffffff;
        text-decoration: none;
    }

    .layout-list-body {
        padding: 20px 24px 24px;
    }

    .layout-alert {
        border-radius: 12px;
        border: 1px solid #f2cad9;
        background: #fff3f7;
        color: #6b213e;
        font-size: 0.9rem;
        margin-bottom: 18px;
    }

    .layout-data-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        border: 1px solid #f5dbe4;
        border-radius: 14px;
        overflow: hidden;
    }

    .layout-data-table thead th {
        background: #fff7fa;
        color: #7c2d4c;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        padding: 13px 12px;
        border-bottom: 1px solid #f2d3df;
        border-right: 1px solid #f8e6ed;
        vertical-align: middle;
    }

    .layout-data-table thead th:last-child {
        border-right: none;
    }

    .layout-data-table tbody td {
        padding: 13px 12px;
        font-size: 0.89rem;
        line-height: 1.6;
        color: #2f2a2d;
        border-bottom: 1px solid #f8e8ee;
        border-right: 1px solid #faf0f4;
        vertical-align: top;
    }

    .layout-data-table tbody td:last-child {
        border-right: none;
    }

    .layout-data-table tbody tr:last-child td {
        border-bottom: none;
    }

    .layout-data-table tbody tr:hover td {
        background: #fff9fb;
    }

    .layout-thumb {
        width: 72px;
        height: 72px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #f2d3df;
        background: #fff5f8;
        display: block;
        margin: 0 auto;
    }

    .layout-thumb-empty {
        width: 72px;
        height: 72px;
        border-radius: 10px;
        border: 1px dashed #e7bfd0;
        background: #fff8fa;
        color: #9e6b80;
        font-size: 0.72rem;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        margin: 0 auto;
        padding: 4px;
    }

    .layout-desc-full {
        min-width: 220px;
        line-height: 1.6;
        color: #2f2a2d;
    }

    .layout-badge {
        display: inline-block;
        padding: 4px 11px;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 600;
        background: #e6f7ee;
        color: #1f7a4c;
    }

    .layout-badge.is-off {
        background: #fde8ef;
        color: #b83263;
    }

    .layout-action-group {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .layout-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 9px;
        border: 1px solid #f1cedc;
        background: #ffffff;
        color: #6d2c46;
        font-size: 0.82rem;
        text-decoration: none;
        transition: all 0.18s ease;
    }

    .layout-action-btn:hover {
        background: #fff0f5;
        color: #c93b6f;
        border-color: #e5adc3;
        text-decoration: none;
    }

    .layout-action-btn.is-delete:hover {
        background: #fff0f2;
        color: #c0264b;
        border-color: #f3b5c4;
    }
</style>

<div class="layout-list-wrap">
    <div class="layout-list-card">
        <div class="layout-list-header">
            <a href="dashboard.php?modul=layout&page=layout-tambah" class="layout-btn-add"
                title="tambah layout baru" data-toggle="tooltip" data-placement="top">
                <i class="fa fa-plus-circle"></i> Tambah Layout
            </a>
        </div>

        <div class="layout-list-body">
            <?php
                if (isset($_GET['pesan'])) {
                    switch ($_GET['pesan']) {
                        case 'sukses':
                            echo '<div class="alert layout-alert alert-dismissible fade show" role="alert">
                                    <strong>Sukses!</strong> Layout baru berhasil ditambahkan.
                                  </div>';
                            break;

                        case 'edited':
                            echo '<div class="alert layout-alert alert-dismissible fade show" role="alert">
                                    <strong>Sukses!</strong> Layout berhasil dirubah.
                                  </div>';
                            break;

                        case 'deleted':
                            echo '<div class="alert layout-alert alert-dismissible fade show" role="alert">
                                    <strong>Sukses!</strong> Layout berhasil dihapus.
                                  </div>';
                            break;
                    }
                }
            ?>

            <div class="table-responsive">
                <table class="layout-data-table">
                    <thead>
                        <tr>
                            <th class="text-center" width="5%">No</th>
                            <th class="text-center" width="10%">Foto</th>
                            <th width="16%">Nama Layout</th>
                            <th class="text-center" width="11%">Muat Foto</th>
                            <th width="14%">Jenis Layout</th>
                            <th width="11%">Orientasi</th>
                            <th>Deskripsi</th>
                            <th class="text-center" width="10%">Posting</th>
                            <th class="text-center" width="12%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($layouts)): ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">Belum ada data layout.</td>
                        </tr>
                        <?php else: ?>
                        <?php
                            $no = 1;
                            foreach ($layouts as $row):
                                $imgFile = !empty($row['gambar']) ? '../img/layout/' . rawurlencode(basename($row['gambar'])) : '';
                        ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td class="text-center">
                                <?php if ($imgFile !== ''): ?>
                                    <img src="<?= $imgFile; ?>" alt="<?= htmlspecialchars($row['nama_layout']); ?>" class="layout-thumb">
                                <?php else: ?>
                                    <div class="layout-thumb-empty">Tidak ada foto</div>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($row['nama_layout']); ?></td>
                            <td class="text-center"><?= (int) $row['jumlah_foto']; ?> Foto</td>
                            <td><?= htmlspecialchars($row['jenis_layout']); ?></td>
                            <td><?= ucwords(htmlspecialchars($row['orientasi'])); ?></td>
                            <td>
                                <div class="layout-desc-full">
                                    <?= nl2br(htmlspecialchars($row['deskripsi'])); ?>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="layout-badge<?= ($row['posting'] === 'tidak') ? ' is-off' : ''; ?>">
                                    <?= ucwords(htmlspecialchars($row['posting'])); ?>
                                </span>
                            </td>
                            <td class="text-center text-nowrap">
                                <div class="layout-action-group">
                                    <a href="dashboard.php?modul=layout&page=layout-detail&id=<?= (int) $row['id']; ?>"
                                        class="layout-action-btn" title="detail" data-toggle="tooltip" data-placement="top">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    <a href="dashboard.php?modul=layout&page=layout-edit&id=<?= (int) $row['id']; ?>"
                                        class="layout-action-btn" title="edit" data-toggle="tooltip" data-placement="top">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <a href="dashboard.php?modul=layout&page=layout-hapus&id=<?= (int) $row['id']; ?>"
                                        class="layout-action-btn is-delete" title="hapus" data-toggle="tooltip" data-placement="top"
                                        onclick="return confirm('data ini akan dihapus, apakah anda yakin? ');">
                                        <i class="fa fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>