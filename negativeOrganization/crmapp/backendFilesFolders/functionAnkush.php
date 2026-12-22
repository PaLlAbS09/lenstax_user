<?php
	class commonFunctionAnkush
	{
		/* DATABASE CONNECTION FUNCTION START */
		function connectionDatabase() 
		{
			$connection = mysqli_connect("localhost","lenstaxuser_testcrm_user","Q1w2e3r4@04231","lenstaxuser_testcrm_db");  
			return $connection; 
		}
		/* DATABASE CONNECTION FUNCTION END */
		
		/* PASSWORD ENCRYPTION FUNCTION START */
		function dataEncryption($value)
		{
			$plaintext = base64_encode($value);
			$firstEncode = urlencode($plaintext);
			$secondEncode = base64_encode($firstEncode);
			
			return $secondEncode;
		}
		/* PASSWORD ENCRYPTION FUNCTION END */
		
		/* PASSWORD DECRYPTION FUNCTION START */
		function dataDecryption($value)
		{
			$firstDecode = base64_decode($value);
			$secondDecode = urldecode($firstDecode);
			$decode = base64_decode($secondDecode);
			
			return $decode;
		}
		/* PASSWORD DECRYPTION FUNCTION END */
		
		/* IMAGE RESIZE FUNCTION START */
		function img_resize($target, $newcopy, $w, $h, $ext)
		{
			list($w_orig, $h_orig) = getimagesize($target);
			$scale_ratio = $w_orig / $h_orig;
			$img = "";
			$ext = strtolower($ext);
			if ($ext == "gif")
			{ 
			  $img = imagecreatefromgif($target);
			}
			else if($ext =="png")
			{ 
			  $img = imagecreatefrompng($target);
			}
			else
			{ 
			  $img = imagecreatefromjpeg($target);
			}
			$tci = imagecreatetruecolor($w, $h);
			imagecopyresampled($tci, $img, 0, 0, 0, 0, $w, $h, $w_orig, $h_orig);
			imagejpeg($tci, $newcopy, 90);
		}
		/* IMAGE RESIZE FUNCTION END */
		
		/* NEW ORDER FUNCTION START */
		function addNewOrder($customerId,$organizationId,$productId,$professionalFees,$othersFees,$governmentFees,$amountGST,$percentGST,$totalAmount,$departmentOrder,$assignTo,$whenadded,$remarks)
		{
			$conn = $this->connectDatabase();
			
			$remarks = str_replace("~","&",$remarks);
			$remarks = mysqli_real_escape_string($conn, strip_tags($remarks));
			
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
			
			$order_id = "1".$zero.$ordersId;
			
			$selectOrgName = mysqli_query($conn,"select * from organization_master where organization_id='".$organizationId."'");
			$rowOrgName = mysqli_fetch_array($selectOrgName);
			$organizationName = $rowOrgName['organization_name'];
			
			$selectCustomerMobile = mysqli_query($conn,"select * from customer_master where customer_id='".$customerId."'");
			$rowCustomerMobile = mysqli_fetch_array($selectCustomerMobile);
			$customerName = $rowCustomerMobile['first_name']." ".$rowCustomerMobile['middle_name']." ".$rowCustomerMobile['last_name'];
			
			$selectProductName = mysqli_query($conn,"select product_name from product_master where product_id='".$productId."'");
			$rowProductName = mysqli_fetch_array($selectProductName);
			$productName = $rowProductName['product_name'];
			
			$insert = mysqli_query($conn,"insert into order_master set order_id='".$order_id."',customer_id='".$customerId."',organization_id='".$organizationId."',product_id='".$productId."',orders_department='".$departmentOrder."',order_remarks='".$remarks."',create_on='".$whenadded."',create_by='".$_SESSION['user_id']."',assigned_to='".$assignTo."',payment_status='1',orders_status='1'");
			if($insert)
			{
				$taxAmount = round(($professionalFees*$percentGST)/100,2);
				$totalProfessionalFees = $taxAmount+$professionalFees;
				$insertPayment = mysqli_query($conn,"insert into payment_details set transaction_type='Order',transaction_id='".$order_id."',customer_id='".$customerId."',organization_id='".$organizationId."',professional_fees='".$professionalFees."',tax_percent='".$percentGST."',tax_amount='".$taxAmount."',total_professional_fees='".$totalProfessionalFees."',paid_professional_fees='0',govt_fees='".$governmentFees."',paid_govt_fees='0',other_fees='".$othersFees."',paid_other_fees='0'");
				if($insertPayment)
				{
					$totalAmount = $totalProfessionalFees+$governmentFees+$othersFees;
					$totalAmount = round($totalAmount,2);
					
					$particularDetails = "Order ID : ".$order_id."<br>Organization Name : ".$organizationName."<br>Product Name : ".$productName;
					$updateQuery = mysqli_query($conn,"update counter set order_id='$ordersId' where id='1'");
					$insertStatement = mysqli_query($conn,"insert into organization_ledger_statement set customer_id='".$customerId."',organization_id='".$organizationId."',transaction_date='".date("Y-m-d")."',transaction_type='Order',transaction_id='".$order_id."',particular_details='".$particularDetails."',debit_amount='".$totalAmount."'");
					if($insertStatement)
					{
						return 1;
					}
					else
					{
						return 0;
					}
				}
				else
				{
					return 2;
				}
			}
			else
			{
				return 3;
			}
		}
		/* NEW ORDER FUNCTION END */  
		
		/* UPDATE ORDER FUNCTION START */ 
		function updateOrder($orderId,$customerId,$organizationId,$productId,$professionalFees,$othersFees,$governmentFees,$amountGST,$percentGST,$totalAmount,$departmentOrder,$assignTo,$whenadded,$remarks)
		{
			$conn = $this->connectDatabase();
			
			$remarks = str_replace("~","&",$remarks);
			$remarks = mysqli_real_escape_string($conn, strip_tags($remarks));
			
			$order_id = $this->dataDecryption($orderId);
			
			$selectOrderDetails = mysqli_query($conn,"select * from order_master where order_id='".$order_id."'");
			$rowOrderDetails = mysqli_fetch_array($selectOrderDetails);

			$selectOrderPaymentDetails = mysqli_query($conn,"select * from payment_details where transaction_id='".$order_id."' and transaction_type='Order'");
			$rowOrderPaymentDetails = mysqli_fetch_array($selectOrderPaymentDetails);
			
			$totalTransactionAmountOld = $rowOrderPaymentDetails['professional_fees']+$rowOrderPaymentDetails['tax_amount']+$rowOrderPaymentDetails['govt_fees']+$rowOrderPaymentDetails['other_fees'];
			$taxAmount = round(($professionalFees*$percentGST)/100,2);
			$totalProfessionalFees = $taxAmount+$professionalFees;
			$newTotalTransactionalAmount = $totalProfessionalFees+$governmentFees+$othersFees;
			
			$selectOrganization = mysqli_query($conn,"select * from organization_master where organization_id='".$organizationId."'");
			$rowOrganization = mysqli_fetch_array($selectOrganization);
			$selectProductName = mysqli_query($conn,"select product_name from product_master where product_id='".$productId."'");
			$rowProductName = mysqli_fetch_array($selectProductName);
			$productName = $rowProductName['product_name'];
			
			$particularDetails = "Order ID : ".$order_id."<br>Organization Name : ".$rowOrganization['organization_name']."<br>Product Name : ".$productName;
			$updateLedgerStatement = mysqli_query($conn,"update organization_ledger_statement set customer_id='".$customerId."',organization_id='".$organizationId."',particular_details='".$particularDetails."',debit_amount='".$newTotalTransactionalAmount."' where transaction_type='Order' and transaction_id='".$order_id."'");
			
			$updateOrderDetails = mysqli_query($conn,"update order_master set customer_id='".$customerId."',organization_id='".$organizationId."',product_id='".$productId."',orders_department='".$departmentOrder."',order_remarks='".$remarks."',assigned_to='".$assignTo."' where order_id='".$order_id."'");
			$updatePaymentDetails = mysqli_query($conn,"update payment_details set customer_id='".$customerId."',organization_id='".$organizationId."',professional_fees='".$professionalFees."',tax_percent='".$percentGST."',tax_amount='".$taxAmount."',total_professional_fees='".$totalProfessionalFees."',govt_fees='".$governmentFees."',other_fees='".$othersFees."' where transaction_type='Order' and  transaction_id='".$order_id."'");
			
			if($updatePaymentDetails==1 || $updateOrderDetails==1 || $updateLedgerStatement==1)
			{
				return 1;
			}
			else
			{
				return 0;
			}
		}
		/* UPDATE ORDER FUNCTION END */

		/* INSERT QUERY CLASS START */
		function insertQuery($tableName,$value)
		{
			$connection = $this->connectionDatabase();
			$query = mysqli_query($connection,"insert into ".$tableName." set ".$value); 
			return $query;
		}
		/* INSERT QUERY CLASS END */ 

		/* Fetch IP START*/
		function get_client_ip() 
		{
		    $ipaddress = '';
		    if (getenv('HTTP_CLIENT_IP'))
		    {
		        $ipaddress = getenv('HTTP_CLIENT_IP');
		    }
		    else if(getenv('HTTP_X_FORWARDED_FOR'))
		    {
		        $ipaddress = getenv('HTTP_X_FORWARDED_FOR');
		    }
		    else if(getenv('HTTP_X_FORWARDED'))
		    {
		        $ipaddress = getenv('HTTP_X_FORWARDED');
		    }
		    else if(getenv('HTTP_FORWARDED_FOR'))
		    {
		        $ipaddress = getenv('HTTP_FORWARDED_FOR'); 
		    }
		    else if(getenv('HTTP_FORWARDED'))
		    {
		       $ipaddress = getenv('HTTP_FORWARDED'); 
		    }
		    else if(getenv('REMOTE_ADDR'))
		    {
		        $ipaddress = getenv('REMOTE_ADDR'); 
		    }
		    else
		    {
		        $ipaddress = 'UNKNOWN';
		    }
		    return $ipaddress;
		}
		/* Fetch IP END*/

		/* INSERT LOG DETAILS CLASS START */
		function insertLogDetails($userId,$logType,$logDetails)
		{
			$connection = $this->connectionDatabase();
			// $query = mysqli_query($connection,"insert into crm_log_table set user_id='".$userId."',log_type='".$logType."',log_details='".$logDetails."',ip='".$ip."',operation_date_time='".$operationDateTime."'"); 

			$operationDateTime = date('Y-m-d H:i:s');
			$ip = $this->get_client_ip();
			$insert = $this->insertQuery("crm_log_table","user_id='".$userId."',log_type='".$logType."',log_details='".$logDetails."',ip='".$ip."',operation_date_time='".$operationDateTime."'");

			if ($insert)
			{
				return 1;
			}
			else
			{
				return 0;
			}
		}
		/* INSERT LOG DETAILS CLASS END */
	}
?> 