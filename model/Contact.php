<?php
require_once('Connection.php');

class Contact extends Connection{

    private $conn;
    private $table = 'kontak';

    public function __construct(){
        parent::__construct();
        $this->conn = $this->getConnection();
    }

    public function getAll(){
        $sql = "SELECT * FROM {$this->table}";

        $result = $this->conn->query($sql);

        $data = array();

        if($result->num_rows > 0){
            while($row = $result->fetch_assoc()){
                $data[] = $row;
            }
        }
        return $data;
    }

    public function getById($id){
        $sql = "SELECT * FROM {$this->table} WHERE id='{$id}'";
        $query = $this->conn->query($sql);
        $result = $query->fetch_array();

        return $result;        
    }

    public function insert($nama, $kontak, $sosialmedia){
        $query = $this->conn->prepare("INSERT INTO musik(nama, kontak, sosial_media) VALUES(?,?,?)");
        $query->bind_param("sss", $nama, $kontak, $sosial_media);
        $result = $query->execute();
        return $result;
    }

    public function update($id, $nama, $kontak, $sosial_media){
        $query = $this->conn->prepare("
            UPDATE musik
            SET nama = ?, kontak = ?, sosial_media = ?
            WHERE id = ?
        ");

        // 6 parameter: 5 string + 1 integer (id)
        $query->bind_param("sssi", $nama, $kontak, $sosial_media, $id);

        $result = $query->execute();
        return $result;
    }

    #delete
    public function delete($id){
        $sql = "DELETE FROM {$this->table} WHERE id = '$id'";
        return $this->conn->query($sql);
    }
}

// $musik = new Musik();
// var_dump($musik->getAll());