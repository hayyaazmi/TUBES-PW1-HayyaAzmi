<?php
header('Content-Type: application/json; charset=utf-8');

$modelDir = realpath(__DIR__ . '/../model');
if ($modelDir === false) {
    http_response_code(500);
    echo json_encode(['error' => 'Model directory not found']);
    exit;
}

$prevCwd = getcwd();
chdir($modelDir);
require_once 'Musik.php';
if ($prevCwd !== false) {
    chdir($prevCwd);
}

$negaraMap = [
    'GBR' => 'United Kingdom',
    'USA' => 'United States',
    'JPN' => 'Japan',
    'KOR' => 'South Korea',
    'CHN' => 'China',
    'PHL' => 'Philippines',
    'IDN' => 'Indonesia',
    'IND' => 'India',
];

$kode   = strtoupper(trim((string) ($_GET['kode'] ?? '')));
$negara = trim((string) ($_GET['negara'] ?? ''));

if ($negara === '' && isset($negaraMap[$kode])) {
    $negara = $negaraMap[$kode];
}

try {
    $musik = new Musik();
    $rows  = $musik->getPublished($negara !== '' ? $negara : null);

    $tracks = [];
    foreach ($rows as $row) {
        if (empty($row['audio'])) {
            continue;
        }
        $tracks[] = [
            'id'         => (int) ($row['id'] ?? 0),
            'judul'      => (string) ($row['judul'] ?? ''),
            'penyanyi'   => (string) ($row['penyanyi'] ?? ''),
            'deskripsi'  => (string) ($row['deskripsi'] ?? ''),
            'genre'      => (string) ($row['genre'] ?? ''),
            'negara'     => (string) ($row['negara'] ?? ''),
            'tahun'      => (int) ($row['tahun_rilis'] ?? 0),
            'cover'      => (string) ($row['cover'] ?? ''),
            'foto_artis' => (string) ($row['foto_artis'] ?? ''),
            'audio'      => (string) ($row['audio'] ?? ''),
        ];
    }

    shuffle($tracks);

    echo json_encode([
        'negara' => $negara !== '' ? $negara : 'ALL',
        'tracks' => $tracks,
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to load music']);
}