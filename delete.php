<?php
$servername= "localhost";
$dbuser = "root";
$dbpassword = "";
$dbname = customer_record;
$com = new mysqli($servername, $dbuser, $dbname);
if(isset($_GET['id']))
    $id = $_GET['id'];
$sql = "DELETE FROM customers_record where id=$id";
if($comm->query($sql) === true){
echo "record deleted successfully.<br>";
}
else{
    echo "error deleting  customer_record: ".$conn->error;
}
}
    $com->close();
    echo "<a href='read.php'>Back to records</a>";
    ?>