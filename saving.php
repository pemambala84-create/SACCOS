<?php

session_start();

include "connection.php";


$id=$_SESSION['member_id'];



$sql="
SELECT * FROM savings 
WHERE member_id='$id'
";


$result=mysqli_query($conn,$sql);


?>


<h2>
My Savings
</h2>



<table border="1">


<tr>

<th>Amount</th>

<th>Date</th>

</tr>



<?php

while($row=mysqli_fetch_assoc($result)){


?>

<tr>


<td>
<?php echo $row['amount']; ?>
</td>



<td>
<?php echo $row['saving_date']; ?>
</td>


</tr>


<?php

}

?>


</table>