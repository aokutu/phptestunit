<?php 

function welcomeMessage() {
    return "WELCOME HOME";
}


function Add($nb1,$nb2){

    echo $nb1 + $nb2;

}

class Student {
    public $name ;
    public $age ;
    private $code; 
    protected $contact ;
    public function __destruct( ){
        print $this->name;
    }
    
}

$student = new Student();
$student->name ="andrew";


print welcomeMessage();

print Add(5,6);
?>