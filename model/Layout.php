<?php
require_once('Connection.php');

class Layout extends Connection
{
    private $conn;
    private $table = 'layout';

    public function __construct()
    {
        parent::__construct();
        $this->conn = $this->getConnection();
    }

    public function getAll()
    {
        $sql    = "SELECT * FROM {$this->table} ORDER BY id DESC";
        $result = $this->conn->query($sql);
        $data   = [];

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }
        return $data;
    }

    public function getById($id)
    {
        $id   = (int) $id;
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id = ? LIMIT 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        return $res ? $res->fetch_assoc() : null;
    }

    public function insert($nama_layout, $jumlah_foto, $jenis_layout, $orientasi, $gambar, $deskripsi, $posting)
    {
        $jumlah_foto = (int) $jumlah_foto;
        $stmt = $this->conn->prepare("
            INSERT INTO {$this->table} (nama_layout, jumlah_foto, jenis_layout, orientasi, gambar, deskripsi, posting)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("sisssss", $nama_layout, $jumlah_foto, $jenis_layout, $orientasi, $gambar, $deskripsi, $posting);
        return $stmt->execute();
    }

    public function update($id, $nama_layout, $jumlah_foto, $jenis_layout, $orientasi, $gambar, $deskripsi, $posting)
    {
        $id          = (int) $id;
        $jumlah_foto = (int) $jumlah_foto;
        $stmt = $this->conn->prepare("
            UPDATE {$this->table}
            SET nama_layout = ?, jumlah_foto = ?, jenis_layout = ?, orientasi = ?, gambar = ?, deskripsi = ?, posting = ?
            WHERE id = ?
        ");
        $stmt->bind_param("sisssssi", $nama_layout, $jumlah_foto, $jenis_layout, $orientasi, $gambar, $deskripsi, $posting, $id);
        return $stmt->execute();
    }

    public function delete($id)
    {
        $id  = (int) $id;
        $row = $this->getById($id);
        if ($row && !empty($row['gambar'])) {
            $filePath = __DIR__ . '/../img/layout/' . basename($row['gambar']);
            if (is_file($filePath)) {
                @unlink($filePath);
            }
        }

        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function uploadGambar($file)
    {
        if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return ['ok' => true, 'filename' => ''];
        }
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'filename' => '', 'error' => 'Gagal mengupload gambar.'];
        }

        $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
        $ext        = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExt, true)) {
            return ['ok' => false, 'filename' => '', 'error' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.'];
        }

        $dir = __DIR__ . '/../img/layout/';
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $filename = 'layout_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        if (!move_uploaded_file($file['tmp_name'], $dir . $filename)) {
            return ['ok' => false, 'filename' => '', 'error' => 'Tidak dapat menyimpan file ke folder img/layout.'];
        }

        return ['ok' => true, 'filename' => $filename];
    }
}