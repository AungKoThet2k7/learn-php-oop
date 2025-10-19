<?php

require_once "./autoLoad.php";




function animalSonnd(Animal $animal){
    return $animal->makeSound();
};

$dog = new Dog();
$cat = new Cat();
echo animalSonnd($dog);
echo animalSonnd($cat);



// $square = new Square();
// $Circle = new Circle();

// print($square->showName(5));
// print($square->area(5));
// print("\n");
// print($Circle->showName());
// print($Circle->area(5));


// $model = new Model();

// $model->select(["id", "name", "pocket_money"])
//     ->where("pocket_money", ">", 300)
//     ->orderBy("id")
//     ->limit(3);

// print_r($model->get());

// $Student = new Student();

// print_r($Student->select()->limit(5)->get());



// $p= new ParentClass("aaa","bbb","ccc");
// print_r($p);

// $c = new Child("aaa", "bbb", "ccc", "ddd", "eee");
// print_r($c);


// $bankAcc = new BankAccount("Aung Aung", 1000);
// // $bankAcc->deposit(500);
// $bankAcc->transfar("Kyaw Kyaw", 200);
// echo "\n";
// print($bankAcc->checkBalance());







// $qb = new QueryBuilder("students");
// $courses = $qb->select(["id", "title", "fee"])
//     ->where("fee", ">", 1000)
//     ->orderBy("title", "DESC")
//     ->limit(5)
//     ->get();

// $students = $qb->select()
//     ->where("gender_id", "=", 1)
//     ->orderBy("name", "DESC")
//     ->orderBy("id")
//     ->limit(5)
//     ->get();

// $db = new Db("localhost", "akt", "root", "wad_school");
// print_r($db->get($students));



// $fw = new FileWriter("./note/text.txt");
// $fw->write("Hello World\n");
// $fw->write("Testing file writer\n");
// $fw->write("coding...\n");

// $Db = new Db("localhost", "akt", "root", "wad_school");
// $courses = $Db->get("SELECT * FROM courses");
// print_r($courses);


// $me = new Person("Aung Aung", 18, "male");
// $me->name = "Aung Aung";
// $me->age = 18;
// $me->gender = "male";
// print_r($me);
// echo $me->speak("japanese");
// echo "\n";
// echo $me->learn("PHP OOP");

// $you = new Person();
// $you->name = "Aye Aye";
// $you->age = 19;
// $you->gender = "female";
// print_r($you);
// echo $you->speak();

// $myPhone = new Phone();
// $myPhone->brand = "Samsung";
// $myPhone->model = "S10";
// print_r($myPhone);
// echo $myPhone->call();
// echo $myPhone->usingInternet();