<?php


class Db
{
    // properties
    private $conn;

    // constructor
    function __construct($serverName, $username, $password, $dbname)
    {
        $this->conn = new mysqli($serverName, $username, $password, $dbname);
        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }
    }



    // methods
    public function first(string $sql): mixed
    {
        $query = $this->conn->query($sql);
        $row = $query->fetch_object();
        return $row;
    }

    public function get(string $sql): mixed
    {
        $query = $this->conn->query($sql);
        $rows = [];
        while ($row = $query->fetch_object()) {
            $rows[] = $row;
        }
        return $rows;
    }

    function __destruct()
    {
        $this->conn->close();
    }
}
