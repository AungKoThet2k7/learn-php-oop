<?php

class Model extends Database
{
    private $sql = "";
    protected $table;

    public function select(mixed $column = "*"): self
    {
        $current = is_array($column) ? implode(",", $column) : $column;
        $this->sql .= "SELECT $current FROM $this->table";
        return $this;
    }

    public function where($column, $operator, $value): self
    {

        $current = strpos($this->sql, "WHERE") ? "AND" : "WHERE";
        $this->sql .= " $current $column $operator $value";
        return $this;
    }

    public function orderBy($column, $order = "ASC"): self
    {
        $current = strpos($this->sql, "ORDER BY") ? "," : "ORDER BY";
        $this->sql .= " $current $column $order";
        return $this;
    }

    public function limit($limit, $offset = 0): self
    {
        if (!strpos($this->sql, "LIMIT")) {
            $this->sql .= " LIMIT $offset, $limit";
        }
        return $this;
    }

    public function first(): mixed
    {
        $query = $this->conn->query($this->sql);
        $row = $query->fetch_object();
        return $row;
    }

    public function get(): mixed
    {
        $query = $this->conn->query($this->sql);
        $rows = [];
        while ($row = $query->fetch_object()) {
            $rows[] = $row;
        }
        return $rows;
    }
}
