<?php
$servername= "localhost";
$dbuser = "root";
$dbpassword = "";
$dbname = "customer_record";
$com = new mysqli($servername, $dbpassword, $dbuser, $dbname);
if($conn->connect_error){
die("connection failed: " .$conn->connect_error);
}
$sql = "SELECT * FROM customers_record";
$result = $conn->query($sql);
echo "<h1>customers records</h1>";
echo "table border= '1' cellpading= '8'>
<tr>
<th>ID</th>
<th>customernumber</th>
<th>telephonenumber</th>
<th>bankaccount</th>
<th>date</th>
<th>referees</th>
<th>terms and conditions</th>
</tr>";
if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        echo "<tr>"
        <td>{$row['id']}</td>
        <td>{$row['customernumber']}</td>
        <td>{$row['telephonenumber']}</td>
        <td>{$row['bankaccount']}</td>
        <td>{$row['date']}</td>
        <td>{$row['referees']}</td>
        <td>{$row['terms and conditions']}</td>
        </td>
        <a href='update.php?id={$row['id']}'>Edit</a>
        <a href='delete.php?id={$row['id']}'onclick='return comfirm(\delete this record?\"');
        </td>'';
        </tr>
    }
    else {
echo "<tr><td colspan='9'>No recordsfound.</td></tr>";
    }
    echo "</table>";
    $conn->close();
}
?>
<br><a href="form.html">Add New Record</a>