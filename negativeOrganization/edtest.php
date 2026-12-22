<?php
	/*session_start();
	include 'base/databaseConnection.php';
	

	echo $function->dataEncryption("LTA00000006");*/

	/*$_SESSION['testing_session'] = "TestingAnkush";
	$param = array("name"=> "Ankush","job"=> $value_i);
	$param = http_build_query($param);
    $ch = curl_init();
    /*curl_setopt($ch, CURLOPT_URL, "https://reqres.in/api/users");*/
    /*curl_setopt($ch, CURLOPT_URL, "https://hall.burdwan-municipality.online/test.php");
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $param);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $returnData = curl_exec($ch);
    $echo = json_decode($returnData);
    print_r($echo);
	/*echo "<br>";
	echo $dec_str = $aesJava->decrypt($returnData, ENCRYPTION_KEY, 128);*/

	session_start();
	include 'AesForJava.php';
	$aesJava = new AesForJava();
	
	header('Content-Type:application/json');
	$value_i = $aesJava->decrypt($_POST['requisition_details'], ENCRYPTION_KEY, 128);
	$data = array("agentId"=> $_POST['agentId'],"agentKey"=> $_POST['agentKey'],"transactionId"=> $_POST['transactionId'],"requisition_details"=> $value_i);
	$return = array("status"=>"success","data"=>$data);
	$returnVal = json_encode($return);
	echo $returnVal;
?>