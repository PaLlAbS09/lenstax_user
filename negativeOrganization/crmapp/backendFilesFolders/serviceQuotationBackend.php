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
    	if(in_array(45, $user_roles))
		{
			$role = $_POST['role']; 
			
			if($role=="addNewRow")
			{
				$selectService = $_POST['selectService'];
				$serviceCycle = $_POST['serviceCycle'];
				$professionalFees = $_POST['professionalFees'];
				$governmentFees = $_POST['governmentFees'];
				$otherFees = $_POST['otherFees'];
				
				if($selectService!="" && $professionalFees!="")
				{
					$baseArray = array("selectService"=>$selectService,"professionalFees"=>$professionalFees,"governmentFees"=>$governmentFees,"otherFees"=>$otherFees,"serviceCycle"=>$serviceCycle);
					if(isset($_SESSION['serviceDetailsQuotation']) && $_SESSION['serviceDetailsQuotation']!="")
					{
						array_push($_SESSION['serviceDetailsQuotation'],$baseArray);
					}
					else
					{
						$_SESSION['serviceDetailsQuotation'] = "";
						$_SESSION['serviceDetailsQuotation'] = array($baseArray);
					}
				}
				
				$count = sizeof($_SESSION['serviceDetailsQuotation']);
				if($count>0 && isset($_SESSION['serviceDetailsQuotation']) && $_SESSION['serviceDetailsQuotation']!="")
				{
					$orderProductDetails = $_SESSION['serviceDetailsQuotation'];
					for($row=0;$row<$count;$row++)
					{
						if($orderProductDetails[$row]['selectService']!="")
						{
							$selectProductName = mysqli_query($conn,"select * from service_master where id='".$orderProductDetails[$row]['selectService']."'");
							$rowProductName = mysqli_fetch_array($selectProductName);
							echo "<tr><td>".$rowProductName['service_name']."</td><td>".$orderProductDetails[$row]['professionalFees']."</td><td>".$orderProductDetails[$row]['governmentFees']."</td><td>".$orderProductDetails[$row]['otherFees']."</td><td>".$orderProductDetails[$row]['serviceCycle']."</td><td><input type='button' value='Remove' class='btn btn-danger btn-sm' onclick='removeServiceDetailsRow(".$row.")'></td></tr>";
						}
					}
				}
			}
			else if($role=="removeServiceDetailsRow")
			{
				$key = $_POST['rowIdVal'];
				$orderProductDetails = $_SESSION['serviceDetailsQuotation'];
				$orderProductDetails[$key]["selectService"] = "";
				$orderProductDetails[$key]["professionalFees"] = "";
				$orderProductDetails[$key]["governmentFees"] = "";
				$orderProductDetails[$key]["otherFees"] = "";
				$orderProductDetails[$key]["serviceCycle"] = "";
				$_SESSION['serviceDetailsQuotation'] = $orderProductDetails;
				
				$count = count($_SESSION['serviceDetailsQuotation']);
				if($count>0 && isset($_SESSION['serviceDetailsQuotation']) && $_SESSION['serviceDetailsQuotation']!="")
				{
					$orderProductDetails = $_SESSION['serviceDetailsQuotation'];
					for($row=0;$row<$count;$row++)
					{
						if($orderProductDetails[$row]['selectService']!="")
						{
							$selectProductName = mysqli_query($conn,"select * from service_master where id='".$orderProductDetails[$row]['selectService']."'");
							$rowProductName = mysqli_fetch_array($selectProductName);
							echo "<tr><td>".$rowProductName['service_name']."</td><td>".$orderProductDetails[$row]['professionalFees']."</td><td>".$orderProductDetails[$row]['governmentFees']."</td><td>".$orderProductDetails[$row]['otherFees']."</td><td>".$orderProductDetails[$row]['serviceCycle']."</td><td><input type='button' value='Remove' class='btn btn-danger btn-sm' onclick='removeServiceDetailsRow(".$row.")'></td></tr>";
						}
					}
				}
			} 
			else if($role=="addNewService")
			{
				$organizationName = mysqli_real_escape_string($conn, strip_tags($_POST['organizationName']));
				$customerName = mysqli_real_escape_string($conn, strip_tags($_POST['customerName']));
				$customerContact = $_POST['customerContact'];
				$customerEmailId = $_POST['customerEmailId'];
				$remarks = $_POST['remarks'];
				$remarks = str_replace("~","&",$replace);
				$remarks = mysqli_real_escape_string($conn, strip_tags($remarks));
				
				$count = sizeof($_SESSION['serviceDetailsQuotation']);
				if($count>0 && isset($_SESSION['serviceDetailsQuotation']) && $_SESSION['serviceDetailsQuotation']!="")
				{
					$selectQuery = mysqli_query($conn,"select * from counter where id='1'");
					$fetchValue = mysqli_fetch_array($selectQuery);
					$quotationId = $fetchValue['quotation_id'];
					$quotationId++;
					
					$zero="";
					if($quotationId<10){$zero="000000";}
					else if($quotationId<100 && $quotationId>9){$zero="00000";}
					else if($quotationId<1000 && $quotationId>99){$zero="0000";}
					else if($quotationId<10000 && $quotationId>999){$zero="000";}
					else if($quotationId<100000 && $quotationId>9999){$zero="00";}
					else if($quotationId<1000000 && $quotationId>99999){$zero="0";}
					else if($quotationId<10000000 && $quotationId>999999){$zero="";}
					
					$quotation_id = "Q1".$zero.$quotationId;
					
					$insert = mysqli_query($conn,"insert into quotation_master set quotation_id='".$quotation_id."',quotation_type='Service',customer_name='".$customerName."',customer_contact='".$customerContact."',customer_email_id='".$customerEmailId."',organization_name='".$organizationName."',orders_department='NA',order_remarks='".$remarks."',create_on='".$whenadded."',create_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',status='0'");
					$counter = 1;
					if($insert)
					{
						$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
						$logType = "Create Service Quotation";
						$logDetails = "Quotation Id: ".$quotation_id."For Organization Name: ".$organizationName.", Customer Name: ".$customerName." for ".$remarks." - is created by: ".$userId;
						$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);
					}
					$orderProductDetails = $_SESSION['serviceDetailsQuotation'];
					for($row=0;$row<$count;$row++)
					{
						if($orderProductDetails[$row]['selectService']!="")
						{
							$professionalFeesValue =  0;
							$serviceCycle = "";
							
							$serviceIdKey =  $orderProductDetails[$row]['selectService'];
							$professionalFeesValue =  $orderProductDetails[$row]['professionalFees'];
							$serviceCycle =  $orderProductDetails[$row]['serviceCycle'];
							
							$insertProductDetails = mysqli_query($conn,"insert into quotation_service_product_details set quotation_id='".$quotation_id."',customer_name='".$customerName."',organization_name='".$organizationName."',service_id='".$serviceIdKey."',professional_fees='".$professionalFeesValue."',government_fees='0',others_fees='0',service_type='".$serviceCycle."'");
							$counter++;
						}
					}
					if($insert)
					{
						$updateQuery = mysqli_query($conn,"update counter set quotation_id='".$quotationId."' where id='1'");
					}
					
					if($updateQuery)
					{
						$_SESSION['serviceDetailsQuotation'] = "";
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
			else
			{
				echo "3";
			}
		}
	}
?>