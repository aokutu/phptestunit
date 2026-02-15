<?php
print "GET THE SUM OF  NUMBER X AND Y \n";

class Simplesum {
    public $first;
    public $second; 

    public function Getsum(){
        print $this->first + $this->second."\n";
    }
}

$Simplesum = new Simplesum();

$Simplesum->first =5; 
$Simplesum->second= 6;
print $Simplesum->Getsum();




?>