<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Information</title>
</head>
<body>
   <h1>Information</h1>

<?php
Class Employee{
    public $name;
    public $salary;
    public $totalsalary;
   
    function show(){
echo "Name:". $this->name."<br>";
echo "Salary:". $this->salary."<br>";
echo "over Salary:". $this->totalsalary."<br><br>";


 }

}

$employee1= new Employee();
$employee1->name= "Ali";
$employee1->salary= "50000";
$employee1->totalsalary= "60000";

$employee2= new Employee();
$employee2->name= "Ahmad";
$employee2->salary= "40000";
$employee2->totalsalary= "5000";


$employee1->show();
$employee2->show();
?>
</body>
</html>