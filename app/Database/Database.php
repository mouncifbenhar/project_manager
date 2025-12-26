<?php

class Database 
{
   
    private static $instance = null;
    private $conn ;

    private function __construct()
    {
        $config = require __DIR__ . '/../../config/database.php';
        $this->conn = new PDO("mysql:host={$config['host']};dbname={$config['dbname']};charset=utf8",$config['username'],$config['password']);

    }

    public static function getInstance(){
        if(self::$instance === null){
           self::$instance = new Database();
        }
        return self::$instance ;
    }
    public function getConn(){
           return $this->conn;
    }
    
}
