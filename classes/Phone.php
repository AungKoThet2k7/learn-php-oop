<?php

class Phone {
    // Properties
    public $brand;
    public $model;

    // Methods
    public function call() {
        return $this->brand . " " . $this->model . " can Call";
    }

    public function usingInternet(){
        return $this->brand . " " . $this->model . " can Using Internet";
    }
}