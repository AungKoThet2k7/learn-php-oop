<?php

class Database
{
    // properties
    protected $conn;

    // constructor
    function __construct()
    {
        $serverName = "localhost";
        $username = "akt";
        $password = "root";
        $dbname = "wad_school";
        $this->conn = new mysqli($serverName, $username, $password, $dbname);
        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }
    }

    function __destruct()
    {
        $this->conn->close();
    }
}
