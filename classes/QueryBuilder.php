<?php

class QueryBuilder
{
    private $sql = "";
    private $table = "";

    function __construct($table)
    {
        $this->table = $table;
        return $this;
    }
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

    function get()
    {
        return $this->sql;
    }
}
