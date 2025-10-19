<?php

class Circle extends Shape
{
    public function area($length)
    {
        return pi() * $length;
    }

    public function  showName()
    {
     return "Circle";   
    }
}