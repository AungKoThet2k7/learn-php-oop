<?php

class FileWriter
{
    public $filehandle;

    public function __construct($filename)
    {
        $this->filehandle = fopen($filename, "a+");
        if (!$this->filehandle) {
            die("Unable to open file!");
        }
    }

    public function write(string $text): void
    {
        fwrite($this->filehandle, $text);
    }

    public function __destruct()
    {
        fclose($this->filehandle);
    }
}
