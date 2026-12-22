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
		
		$orderId = "";
		$particularDetails = ""; 
		$professionalFeesValue =  0;
		$governmentFeesValue =  0;
		$othersFeesValue =  0;
		$totalAmount =  0;

		$customerId = $_POST['customer_id'];
		$orgId = $_POST['org_id'];
		$productIdKey = $_POST['selectProduct'];
		$assignToValue = $_POST['selectAssignTo'];
		$professionalFeesValue = $_POST['professionalFees'];
		$governmentFeesValue = $_POST['governmentFees'];
		$othersFeesValue = $_POST['othersFees'];
		
		$selectOrgName = mysqli_query($conn,"select * from organization_master where organization_id='".$organizationId."'");
		$rowOrgName = mysqli_fetch_array($selectOrgName);
		$organizationName = $rowOrgName['organization_name'];
		
		$selectCustomerMobile = mysqli_query($conn,"select * from customer_master where customer_id='".$customerId."'");
		$rowCustomerMobile = mysqli_fetch_array($selectCustomerMobile);
		$customerName = $rowCustomerMobile['first_name']." ".$rowCustomerMobile['middle_name']." ".$rowCustomerMobile['last_name'];

		if($productIdKey!="" && $professionalFeesValue!="")
		{
			$checkOrderId = mysqli_query($conn,"select * from order_master where customer_id='".$customerId."' and organization_id='".$orgId."'");
			if(mysqli_num_rows($checkOrderId)>0)
			{
				$rowOrderId = mysqli_fetch_array($checkOrderId);
				$orderId = $rowOrderId['order_id'];
			}
			else
			{
				$selectQuery = mysqli_query($conn,"select * from counter where id='1'");
				$fetchValue = mysqli_fetch_array($selectQuery);
				$ordersId = $fetchValue['order_id'];
				$ordersId++;
				
				$zero="";
				if($ordersId<10){$zero="000000";}
				else if($ordersId<100 && $ordersId>9){$zero="00000";}
				else if($ordersId<1000 && $ordersId>99){$zero="0000";}
				else if($ordersId<10000 && $ordersId>999){$zero="000";}
				else if($ordersId<100000 && $ordersId>9999){$zero="00";}
				else if($ordersId<1000000 && $ordersId>99999){$zero="0";}
				else if($ordersId<10000000 && $ordersId>999999){$zero="";} 
				
				$orderId = "1".$zero.$ordersId;

				$insert = mysqli_query($conn,"insert into order_master set order_id='".$orderId."',customer_id='".$customerId."',organization_id='".$orgId."',orders_department='Incorporation',order_remarks='NA',create_on='".$whenadded."',create_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',payment_status='1',orders_status='1'");
				$orderMasterId = mysqli_insert_id($conn);
				$updateQuery = mysqli_query($conn,"update counter set order_id='$ordersId' where id='1'"); 

				if($insert)
				{
					$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
					$logType = "Add New Order";
					$logDetails = "Order Master Id: ".$orderMasterId." - for the Organization Id: ".$orgId." ,Customer Id: ".$customerId." and Order Id: ".$orderId." is Created by: ".$userId." on ".date("Y-m-d H:i:s");
					$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);
				}
			} 
			if($orderId!="")
			{
				$professionalFeesValueWithOutTax = $professionalFeesValue/1.18;
				$professionalFeesValueWithOutTax = round($professionalFeesValueWithOutTax,2);  
				$taxAmount = $professionalFeesValue-$professionalFeesValueWithOutTax;
				$taxAmount = round($taxAmount,2);
				
				$selectProductName = mysqli_query($conn,"select * from product_master where product_id='".$productIdKey."'");
				$rowProductName = mysqli_fetch_array($selectProductName);
				$productName = $rowProductName['product_name'];
				$particularDetails = "Order ID : ".$orderId."<br>Organization Name : ".$organizationName."<br>Product Name : ".$productName;
				
				$paymentTransactionId = "";
				$insertProductDetails = mysqli_query($conn,"insert into order_product_details set order_id='".$orderId."',customer_id='".$customerId."',organization_id='".$orgId."',product_id='".$productIdKey."',professional_fees='".$professionalFeesValue."',government_fees='".$governmentFeesValue."',others_fees='".$othersFeesValue."',assign_to='".$assignToValue."'");
				$paymentTransactionId = mysqli_insert_id($conn);
				$insertPayment = mysqli_query($conn,"insert into payment_details set transaction_type='Order',transaction_id='".$paymentTransactionId."',customer_id='".$customerId."',organization_id='".$orgId."',professional_fees='".$professionalFeesValueWithOutTax."',tax_percent='18',tax_amount='".$taxAmount."',total_professional_fees='".$professionalFeesValue."',paid_professional_fees='0',govt_fees='".$governmentFeesValue."',paid_govt_fees='0',other_fees='".$othersFeesValue."',paid_other_fees='0',customer_professional_fees='".$professionalFeesValueWithOutTax."',customer_tax_percent='18',customer_tax_amount='".$taxAmount."',customer_total_professional_fees='".$professionalFeesValue."',customer_govt_fees='".$governmentFeesValue."',customer_other_fees='".$othersFeesValue."'");
				
				$totalAmount = $professionalFeesValue+$governmentFeesValue+$othersFeesValue;
				$insertStatement = mysqli_query($conn,"insert into organization_ledger_statement set customer_id='".$customerId."',organization_id='".$orgId."',transaction_date='".date("Y-m-d")."',transaction_type='Order',transaction_id='".$paymentTransactionId."',particular_details='".$particularDetails."',debit_amount='".$totalAmount."'");
				
				if($insertProductDetails) 
				{
					$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
					$logType = "Add New Order Product Details";
					$logDetails = "Order Product Details Id: ".$paymentTransactionId." - for the Organization Id: ".$orgId." ,Customer Id: ".$customerId." and Order Id: ".$orderId." is Created by: ".$userId." on ".date("Y-m-d H:i:s");
					$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);
				}
			}

			if($orderId!="")
			{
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
?>