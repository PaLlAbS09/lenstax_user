<?php
	/*include 'base/databaseConnection.php';

	$selectCustomer = mysqli_query($conn,"select * from customer_master order by customer_id asc");
	while($rowCustomer = mysqli_fetch_array($selectCustomer))
	{
		echo $rowCustomer['first_name']." ".$rowCustomer['middle_name']." ".$rowCustomer['last_name']."<br>";
		$userName = $function->dataEncryption($rowCustomer['mobile']);
		$password = $function->dataEncryption("1234");
		$securityPin = rand(100000,999999);
		$insertCustomer = mysqli_query($conn,"insert into customer_login_details set customer_id='".$rowCustomer['customer_id']."',security_pin='".$securityPin."',user_name='".$userName."',password='".$password."'");
	}*/ 
?>