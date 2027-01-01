<?php
require_once('Connection.php');

class Musik extends Connection
{
    private $conn;
    private $table = 'musik';

    public function __construct()
    {
        parent::__construct();
        $this->conn = $this->getConnection();
    }

    public function getAll()
    {
        $sql = "SELECT * FROM {$this->table} ORDER BY id DESC";
        $result = $this->conn->query($sql);

        $data = array();
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }
        return $data;
    }

    public function getPublished(?string $negara = null)
    {
        if ($negara !== null && $negara !== '') {
            $stmt = $this->conn->prepare(
                "SELECT * FROM {$this->table} WHERE posting = 'ya' AND negara = ? ORDER BY id DESC"
            );
            $stmt->bind_param("s", $negara);
            $stmt->execute();
            $result = $stmt->get_result();
        } else {
            $result = $this->conn->query(
                "SELECT * FROM {$this->table} WHERE posting = 'ya' ORDER BY id DESC"
            );
        }

        $data = array();
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }
        return $data;
    }

    public function getAllPosted(): array
    {
        return $this->getPublished();
    }

    public function getById($id)
    {
        $id = (int) $id;
        $sql = "SELECT * FROM {$this->table} WHERE id = {$id}";
        $query = $this->conn->query($sql);
        return $query ? $query->fetch_assoc() : null;
    }

    public function insert($tahun_rilis, $penyanyi, $judul, $deskripsi, $genre, $negara = 'Indonesia', $cover = null, $foto_artis = null, $audio = null, $posting = 'tidak')
    {
        $tahun_rilis = (int) $tahun_rilis;
        $posting = ($posting === 'ya') ? 'ya' : 'tidak';

        $query = $this->conn->prepare("
            INSERT INTO {$this->table}
                (judul, deskripsi, tahun_rilis, penyanyi, genre, negara, cover, foto_artis, audio, posting)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $query->bind_param(
            "ssisssssss",
            $judul,
            $deskripsi,
            $tahun_rilis,
            $penyanyi,
            $genre,
            $negara,
            $cover,
            $foto_artis,
            $audio,
            $posting
        );
        return $query->execute();
    }

    public function update($id, $tahun_rilis, $penyanyi, $judul, $deskripsi, $genre, $negara = 'Indonesia', $cover = null, $foto_artis = null, $audio = null, $posting = 'tidak')
    {
        $id = (int) $id;
        $tahun_rilis = (int) $tahun_rilis;
        $posting = ($posting === 'ya') ? 'ya' : 'tidak';

        $query = $this->conn->prepare("
            UPDATE {$this->table}
            SET judul = ?, deskripsi = ?, tahun_rilis = ?, penyanyi = ?, genre = ?,
                negara = ?, cover = ?, foto_artis = ?, audio = ?, posting = ?
            WHERE id = ?
        ");
        $query->bind_param(
            "ssisssssssi",
            $judul,
            $deskripsi,
            $tahun_rilis,
            $penyanyi,
            $genre,
            $negara,
            $cover,
            $foto_artis,
            $audio,
            $posting,
            $id
        );
        return $query->execute();
    }

    public function delete($id)
    {
        $id = (int) $id;
        $sql = "DELETE FROM {$this->table} WHERE id = {$id}";
        return $this->conn->query($sql);
    }
}