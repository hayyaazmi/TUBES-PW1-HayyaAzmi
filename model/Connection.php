<?php

class Connection{
    private $conn;
    private $host = 'localhost';
    private $user = 'root';
    private $password = '';
    private $dbname = 'myadmin';

    public function __construct(){
        $this->conn = new mysqli($this->host, $this->user, $this->password, $this->dbname);

        //cek
        // if($this->conn->connect_error){
        //     die('Gagal Terhubung ke Database');
        // }else{
        //     echo 'Terhubung ke Database';
        // }
    }

    public function getConnection(){
        return $this->conn;
    }
}

// $cekKoneksi = new Connection();
// $cekKoneksi->getConnection();

