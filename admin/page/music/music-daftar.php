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

    $negaraFilter = in_array($_GET['negara'] ?? '', $negaraList, true) ? $_GET['negara'] : '';
    $musiks = $musik->getAll();

    if ($negaraFilter !== '') {
        $musiks = array_values(array_filter($musiks, static function ($row) use ($negaraFilter) {
            return ($row['negara'] ?? '') === $negaraFilter;
        }));
    }
?>

<style>
    .music-list-wrap {
    max-width: 1140px;
    margin: 24px auto;
    font-family: 'Poppins', sans-serif;
    }

    .music-list-card {
        background: #ffffff;
        border: 1px solid #c9dff4;
        border-radius: 18px;
        box-shadow: 0 10px 28px rgba(36, 76, 107, 0.08);
        overflow: hidden;
    }

    .music-list-header {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
    gap: 16px;
    padding: 20px 24px;
    background: linear-gradient(135deg, #f5faff 0%, #e5f1fb 100%);
    border-bottom: 1px solid #c9dff4;
    }

    .music-filter-form {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin: 0;
    }

    .music-filter-label {
        margin: 0;
        font-size: 0.85rem;
        font-weight: 600;
        color: #244c6b;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .music-filter-select {
        padding: 8px 12px;
        border-radius: 10px;
        border: 1px solid #c9dff4;
        background: #ffffff;
        color: #203c54;
        font-size: 0.85rem;
        font-weight: 500;
        cursor: pointer;
    }

    .music-filter-select:focus {
        outline: none;
        border-color: #3b74a1;
        box-shadow: 0 0 0 3px rgba(59, 116, 161, 0.14);
    }

    .music-list-title {
        margin: 0;
        font-size: 1.2rem;
        font-weight: 600;
        color: #203c54;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .music-btn-add {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 16px;
        border-radius: 11px;
        background: #244c6b;
        color: #ffffff;
        font-size: 0.86rem;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .music-btn-add:hover {
        background: #19374f;
        color: #ffffff;
    }

    .music-list-body {
        padding: 20px 24px 24px;
    }

    .music-alert {
        border-radius: 12px;
        border: 1px solid #c9dff4;
        background: #eef6fd;
        color: #203c54;
        font-size: 0.9rem;
        margin-bottom: 18px;
    }

    .music-data-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        border: 1px solid #c9dff4;
        border-radius: 14px;
        overflow: hidden;
    }

    .music-data-table thead th {
        background: #f2f8fd;
        color: #244c6b;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        padding: 13px 14px;
        border-bottom: 1px solid #c9dff4;
        border-right: 1px solid #dcebf7;
        vertical-align: middle;
    }

    .music-data-table thead th:last-child {
        border-right: none;
    }

    .music-data-table tbody td {
        padding: 13px 14px;
        font-size: 0.89rem;
        line-height: 1.6;
        color: #203c54;
        border-bottom: 1px solid #e4eff8;
        border-right: 1px solid #edf4fa;
        vertical-align: top;
    }

    .music-data-table tbody td:last-child {
        border-right: none;
    }

    .music-data-table tbody tr:last-child td {
        border-bottom: none;
    }

    .music-data-table tbody tr:hover td {
        background: #f5faff;
    }

    .music-desc-full {
        min-width: 260px;
        line-height: 1.6;
        color: #4f6d88;
    }

    .music-badge {
        display: inline-block;
        padding: 4px 11px;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 600;
        background: #e6f7ee;
        color: #1f7a4c;
    }

    .music-badge.is-off {
        background: #d8e9f8;
        color: #244c6b;
    }

    .music-action-group {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .music-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 9px;
        border: 1px solid #c9dff4;
        background: #ffffff;
        color: #244c6b;
        font-size: 0.82rem;
        text-decoration: none;
        transition: all 0.18s ease;
    }

    .music-action-btn:hover {
        background: #eef6fd;
        color: #19374f;
        border-color: #9ec4e3;
    }

    .music-action-btn.is-delete:hover {
        background: #fff0f2;
        color: #c0264b;
        border-color: #f3b5c4;
    }
</style>

<div class="music-list-wrap">
    <div class="music-list-card">
        <div class="music-list-header">
            <a href="dashboard.php?modul=music&page=music-tambah" class="music-btn-add"
                title="tambah musik baru" data-toggle="tooltip" data-placement="top">
                <i class="fa fa-plus-circle"></i> Tambah Musik
            </a>

            <form method="get" action="dashboard.php" class="music-filter-form">
                <input type="hidden" name="modul" value="music">
                <input type="hidden" name="page" value="music-daftar">
                <label for="filterNegara" class="music-filter-label">
                    <i class="fa fa-globe"></i> Negara
                </label>
                <select name="negara" id="filterNegara" class="music-filter-select" onchange="this.form.submit()">
                    <option value="">Semua Negara</option>
                    <?php foreach ($negaraList as $ngr): ?>
                        <option value="<?= htmlspecialchars($ngr); ?>" <?= ($negaraFilter === $ngr) ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($ngr); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>

        <div class="music-list-body">
            <?php
                if (isset($_GET['pesan'])) {
                    switch ($_GET['pesan']) {
                        case 'sukses':
                            echo '<div class="alert music-alert alert-dismissible fade show" role="alert">
                                    <strong>Sukses!</strong> Musik baru berhasil ditambahkan.
                                  </div>';
                            break;

                        case 'edited':
                            echo '<div class="alert music-alert alert-dismissible fade show" role="alert">
                                    <strong>Sukses!</strong> Musik berhasil dirubah.
                                  </div>';
                            break;

                        case 'deleted':
                            echo '<div class="alert music-alert alert-dismissible fade show" role="alert">
                                    <strong>Sukses!</strong> Musik berhasil dihapus.
                                  </div>';
                            break;
                    }
                }
            ?>

            <div class="table-responsive">
                <table class="music-data-table">
                    <thead>
                        <tr>
                            <th class="text-center" width="5%">No</th>
                            <th width="16%">Judul</th>
                            <th width="15%">Penyanyi</th>
                            <th class="text-center" width="9%">Tahun</th>
                            <th>Deskripsi</th>
                            <th class="text-center" width="10%">Posting</th>
                            <th class="text-center" width="12%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($musiks)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada data musik.</td>
                        </tr>
                        <?php else: ?>
                        <?php
                            $no = 1;
                            foreach ($musiks as $row):
                        ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td><?= htmlspecialchars($row['judul']); ?></td>
                            <td><?= htmlspecialchars($row['penyanyi']); ?></td>
                            <td class="text-center"><?= htmlspecialchars((string) $row['tahun_rilis']); ?></td>
                            <td>
                                <div class="music-desc-full">
                                    <?= nl2br(htmlspecialchars($row['deskripsi'])); ?>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="music-badge<?= ($row['posting'] === 'tidak') ? ' is-off' : ''; ?>">
                                    <?= ucwords(htmlspecialchars($row['posting'])); ?>
                                </span>
                            </td>
                            <td class="text-center text-nowrap">
                                <div class="music-action-group">
                                    <a href="dashboard.php?modul=music&page=music-detail&id=<?= (int) $row['id']; ?>"
                                        class="music-action-btn" title="detail" data-toggle="tooltip" data-placement="top">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    <a href="dashboard.php?modul=music&page=music-edit&id=<?= (int) $row['id']; ?>"
                                        class="music-action-btn" title="edit" data-toggle="tooltip" data-placement="top">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <a href="dashboard.php?modul=music&page=music-hapus&id=<?= (int) $row['id']; ?>"
                                        class="music-action-btn is-delete" title="hapus" data-toggle="tooltip" data-placement="top"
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