<?php

class Person
{

    // Properties
    public $name;
    public $age;
    public $gender;

    // Constructor
    public function __construct($inputName, $inputAge, $inputGender)
    {
        $this->name = $inputName;
        $this->age = $inputAge;
        $this->gender = $inputGender;
    }



    // Methods
    public function speak($lang = "English")
    {
        return $this->name . " can speak " . $lang . " language.";
    }

    public function learn($what)
    {
        return $this->name . " is learning " . $what . ".";
    }

    // Destructor
    public function __destruct()
    {
        echo "I am destructor";
    }
};
