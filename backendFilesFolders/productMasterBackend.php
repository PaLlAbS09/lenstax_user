<?php 
	ob_start();
	session_start();
	if(!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id']=="")
	{
		echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=../logout'>";
	}
	else
	{ 
		include 'databaseConnection.php';
		if(in_array(2, $user_roles) || in_array(3, $user_roles))
		{
			$role = $_POST['role']; 
			
			if($role=="productGroupAdd")
			{ 
				$productGroupName = strtoupper($_POST['productGroupName']);
				$productGroupName = str_replace("~","&",$productGroupName);
				$productGroupName = mysqli_real_escape_string($conn,$productGroupName);
				$numRows = mysqli_query($conn,"select * from product_group_master where group_name='".$productGroupName."'");
				if(mysqli_num_rows($numRows)==0)
				{
					$insert = mysqli_query($conn,"insert into product_group_master set group_name='".$productGroupName."',status='1'");
					$id = mysqli_insert_id($conn);
					if($insert)
					{
						$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
						$logType = "Add New Product Group";
						$logDetails = "Product Group id: ".$id." Product Group Name: ".$productGroupName." -is added by: ".$userId;
						$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

						echo "1";
					}
					else
					{
						echo "0";
					}
				}
				else
				{
					echo "2";
				}
			}
			else if($role=="productGroupUpdate")
			{
				$valueId = $function->dataDecryption($_POST['valueId']);
				$productGroupName = strtoupper($_POST['productGroupName']);
				$productGroupName = str_replace("~","&",$productGroupName);
				$productGroupName = mysqli_real_escape_string($conn,$productGroupName);
				$numRows = mysqli_query($conn,"select * from product_group_master where group_name='".$productGroupName."' and group_id not in ('".$valueId."')");
				if(mysqli_num_rows($numRows)==0)
				{
					$update = mysqli_query($conn,"update product_group_master set group_name='".$productGroupName."' where group_id='".$valueId."'");
					if($update)
					{
						$userId = $_SESSION['userDataLenstaxCrm']['user_id'];  
						$logType = "Update Product Group";
						$logDetails = "Product Group id: ".$valueId." Product Group Name: ".$productGroupName." -is updated by: ".$userId;
						$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

						echo "1";
					}
					else
					{
						echo "0";
					}
				}
				else
				{
					echo "2";
				}
			} 
			else if($role=="productAdd")
			{
				$selectProductGroup = $_POST['selectProductGroup'];
				$productName = strtoupper($_POST['productName']);
				$productName = str_replace("~","&",$productName);
				$productName = mysqli_real_escape_string($conn,$productName);
				$professionalFees = $_POST['professionalFees'];
				$governmentFees = $_POST['governmentFees'];
				$initialPayment = $_POST['initialPayment'];
				$taxPercent = 18;
				$taxAmount = 0;
				$feesWithOutTax = 0;
				
				$numRows = mysqli_query($conn,"select * from product_master where group_id='".$selectProductGroup."' and product_name='".$productName."'");
				if(mysqli_num_rows($numRows)==0)
				{
					$feesWithOutTax = $professionalFees/1.18;
					$feesWithOutTax = round($feesWithOutTax,2);
					$taxAmount = $professionalFees-$feesWithOutTax;
					$insert = mysqli_query($conn,"insert into product_master set group_id='".$selectProductGroup."',product_name='".$productName."',government_fees='".$governmentFees."',professional_fees='".$feesWithOutTax."',tax_amount='".$taxAmount."',tax_percent='18',inital_payment='".$initialPayment."',created_on='".date("Y-m-d")." ".date("H:i:s")."',created_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',status='1'");
					$id = mysqli_insert_id($conn);
					if($insert)
					{
						$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
						$logType = "Add New Product";
						$logDetails = "Product id: ".$id." Product Name: ".$productName." in the Product Group Name: ".$selectProductGroup." -is added by: ".$userId;
						$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

						echo "1";
					}
					else
					{
						echo "0";
					}
				}
				else
				{
					echo "2";
				}
			} 
			else if($role=="productUpdate")
			{
				$valueIdProduct = $function->dataDecryption($_POST['valueIdProduct']);
				$selectProductGroup = $_POST['selectProductGroup'];
				$productName = strtoupper($_POST['productName']);
				$productName = str_replace("~","&",$productName);
				$productName = mysqli_real_escape_string($conn,$productName); 
				$professionalFees = $_POST['professionalFees'];
				$governmentFees = $_POST['governmentFees'];
				$initialPayment = $_POST['initialPayment'];
				$taxPercent = 18;
				$taxAmount = 0;
				$feesWithOutTax = 0;
				
				$feesWithOutTax = $professionalFees/1.18;
				$feesWithOutTax = round($feesWithOutTax,2);
				$taxAmount = $professionalFees-$feesWithOutTax;
				$totalAmount = $professionalFees+$governmentFees+$initialPayment;

				$numRows = mysqli_query($conn,"select * from product_master where group_id='".$selectProductGroup."' and product_name='".$productName."' and product_id not in ('".$valueIdProduct."')");
				if(mysqli_num_rows($numRows)==0) 
				{
					$insert = mysqli_query($conn,"update product_master set group_id='".$selectProductGroup."',product_name='".$productName."',government_fees='".$governmentFees."',professional_fees='".$feesWithOutTax."',tax_amount='".$taxAmount."',total_amount='".$totalAmount."',tax_percent='18',inital_payment='".$initialPayment."',created_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',created_on='".$whenadded."' where product_id='".$valueIdProduct."'");
					if($insert)
					{
						$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
						$logType = "Update Product";
						$logDetails = "Product id: ".$valueIdProduct." Product Name: ".$productName." in the Product Group Name: ".$selectProductGroup." -is updated by: ".$userId;
						$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

						echo "1";
					}
					else
					{
						echo "0";
					}
				}
				else
				{
					echo "2";
				}
			}
		}
	}
?> 