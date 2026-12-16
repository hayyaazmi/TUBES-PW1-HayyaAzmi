<?php

require_once('Connection.php');
class Auth extends Connection{
    private $conn;

    public function __construct(){
        parent::__construct();
        $this->conn = $this->getConnection();
    }

    public function login($email, $password){
        $sql = "SELECT id_pengguna, email, password FROM auth WHERE email = '".$email."'";
        $query = $this->conn->query($sql);
        
        if($query->num_rows > 0){
            $row = $query->fetch_array();

            if(password_verify($password, $row['password'])){
                //register session
                $_SESSION['id_pengguna'] = $row['id_pengguna'];
                return $row['id_pengguna'];
            }else{
                return false;
            }
        }else{
            return false;
        }
    }
}

// $tesLogin = new Auth();
// echo $tesLogin->login('hayyaazmi@gmail.com', '00000');