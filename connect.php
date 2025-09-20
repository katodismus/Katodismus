<?php
if
($_SERVER ["REQUEST_METHOD"]== "POST"){
$customernumber=$_POST["customernumber"];
$telephonenumber=$_POST["telephonenumber"];
$bankaccount=$_POST["bankaccount"];
$date=$_POST["date"];
$referees=$_POST["referees"];
echo"information successfully entered <br>
$servername= localhost;
$dbuser = root;
$dbpassword =;
$dbname = customer_record;
$com = new mysqli($servername, $dbuser, $dbname)
if($conn->connect_error){
die(connection failed: .$conn->connect_error);
$sql=INSERT INTO customers_records (customernumber, telephonenumber, bankaccount, date, referees)
VALUES ($customernumber, $telephonenumber, $bankaccount, $date, $referees);
if($comm->query($sql) === true){
echo New record created successfully;
}
else{
    echo error: .$com->error;
}
    $com->close();
}
?>
