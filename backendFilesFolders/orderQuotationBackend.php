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
		if(in_array(44, $user_roles))
		{
			$role = $_POST['role']; 
			
			if($role=="addNewRow")
			{ 
				$count = 0;
				$selectService = $_POST['selectService'];
				$description = str_replace("~","&",$_POST['description']);
				$selectAssignTo = $_POST['selectAssignTo'];
				$professionalFees = $_POST['professionalFees'];
				$governmentFees = $_POST['governmentFees'];
				$othersFees = $_POST['othersFees'];

				if($selectService!="" && $selectAssignTo!="")
				{
					$baseArray = array("selectService"=>$selectService,"selectAssignTo"=>$selectAssignTo,"description"=>$description,"professionalFees"=>$professionalFees,"governmentFees"=>$governmentFees,"othersFees"=>$othersFees);
					if(isset($_SESSION['orderProductDetailsQuotation']) && $_SESSION['orderProductDetailsQuotation']!="")
					{
						array_push($_SESSION['orderProductDetailsQuotation'],$baseArray);
					}
					else
					{
						$_SESSION['orderProductDetailsQuotation'] = "";
						$_SESSION['orderProductDetailsQuotation'] = array($baseArray);
					}
				}
				
				$count = count($_SESSION['orderProductDetailsQuotation']);
				if($count>0 && isset($_SESSION['orderProductDetailsQuotation']) && $_SESSION['orderProductDetailsQuotation']!="")
				{
					$orderProductDetailsQuotation = $_SESSION['orderProductDetailsQuotation'];
					for($row=0;$row<$count;$row++)
					{
						if($orderProductDetailsQuotation[$row]['selectService']!="")
						{
							$selectProductName = mysqli_query($conn,"select * from product_master where product_id='".$orderProductDetailsQuotation[$row]['selectService']."'");
							$rowProductName = mysqli_fetch_array($selectProductName);
							$selectUserName = mysqli_query($conn,"select * from user_table where user_id='".$orderProductDetailsQuotation[$row]['selectAssignTo']."'");
							$rowUserName = mysqli_fetch_array($selectUserName);
							echo "<tr><td>".$rowProductName['product_name']."</td><td>".$orderProductDetailsQuotation[$row]['description']."</td><td>".$orderProductDetailsQuotation[$row]['professionalFees']."</td><td>".$orderProductDetailsQuotation[$row]['governmentFees']."</td><td>".$orderProductDetailsQuotation[$row]['othersFees']."</td><td>".$rowUserName['first_name']." ".$rowUserName['last_name']."</td><td><input type='button' value='Remove' class='btn btn-danger btn-sm' onclick='removeProductDetailsRow(".$row.")'></td></tr>";
						}
					}
				}
			}
			else if($role=="removeProductDetailsRow")
			{
				$count = 0;
				$key = $_POST['rowIdVal'];
				$orderProductDetailsQuotation = $_SESSION['orderProductDetailsQuotation'];
				$orderProductDetailsQuotation[$key]["selectService"] = "";
				$orderProductDetailsQuotation[$key]["description"] = "";
				$orderProductDetailsQuotation[$key]["selectAssignTo"] = "";
				$orderProductDetailsQuotation[$key]["professionalFees"] = "";
				$orderProductDetailsQuotation[$key]["governmentFees"] = "";
				$orderProductDetailsQuotation[$key]["othersFees"] = "";
				$_SESSION['orderProductDetailsQuotation'] = $orderProductDetailsQuotation;
				
				$count = count($_SESSION['orderProductDetailsQuotation']);
				if($count>0 && isset($_SESSION['orderProductDetailsQuotation']) && $_SESSION['orderProductDetailsQuotation']!="")
				{
					$orderProductDetailsQuotation = $_SESSION['orderProductDetailsQuotation'];
					for($row=0;$row<$count;$row++)
					{
						if($orderProductDetailsQuotation[$row]['selectService']!="")
						{
							$selectProductName = mysqli_query($conn,"select * from product_master where product_id='".$orderProductDetailsQuotation[$row]['selectService']."'");
							$rowProductName = mysqli_fetch_array($selectProductName);
							$selectUserName = mysqli_query($conn,"select * from user_table where user_id='".$orderProductDetailsQuotation[$row]['selectAssignTo']."'");
							$rowUserName = mysqli_fetch_array($selectUserName);
							echo "<tr><td>".$rowProductName['product_name']."</td><td>".$orderProductDetailsQuotation[$row]['description']."</td><td>".$orderProductDetailsQuotation[$row]['professionalFees']."</td><td>".$orderProductDetailsQuotation[$row]['governmentFees']."</td><td>".$orderProductDetailsQuotation[$row]['othersFees']."</td><td>".$rowUserName['first_name']." ".$rowUserName['last_name']."</td><td><input type='button' value='Remove' class='btn btn-danger btn-sm' onclick='removeProductDetailsRow(".$row.")'></td></tr>";
						}
					}
				}
			} 
			else if($role=="addNewOrder")
			{
				$customerName = $_POST['customerName'];
				$customerContact = $_POST['customerContact'];
				$customerEmailId = $_POST['customerEmailId'];
				$organizationName = $_POST['organizationId'];
				$departmentOrder = $_POST['departmentOrder'];
				$remarks = $_POST['remarks'];
				$remarks = str_replace("~","&",$remarks);

				$count = sizeof($_SESSION['orderProductDetailsQuotation']);
				if($count>0 && isset($_SESSION['orderProductDetailsQuotation']) && $_SESSION['orderProductDetailsQuotation']!="")
				{
					$totalProfessionalFees = 0;
						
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
					
					$insert = mysqli_query($conn,"insert into quotation_master set quotation_id='".$quotation_id."',quotation_type='Order',customer_name='".$customerName."',customer_contact='".$customerContact."',customer_email_id='".$customerEmailId."',organization_name='".$organizationName."',orders_department='".$departmentOrder."',order_remarks='".$remarks."',create_on='".$whenadded."',create_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',status='0'");
					$counter = 1;
					if($insert)
					{
						$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
						$logType = "Create Order Quotation";
						$logDetails = "Quotation Id: ".$quotation_id."For Organization Name: ".$organizationName.", Customer Name: ".$customerName." for ".$remarks." - is created by: ".$userId;
						$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);
					}
					$orderProductDetails = $_SESSION['orderProductDetailsQuotation'];
					for($row=0;$row<$count;$row++)
					{
						if($orderProductDetails[$row]['selectService']!="")
						{
							$professionalFeesValue =  0;
							$governmentFeesValue =  0;
							$othersFeesValue =  0;
							$description = "";
							
							$productIdKey =  $orderProductDetails[$row]['selectService'];
							$description =  mysqli_real_escape_string($conn,$orderProductDetails[$row]['description']);
							$professionalFeesValue =  $orderProductDetails[$row]['professionalFees'];
							$governmentFeesValue =  $orderProductDetails[$row]['governmentFees'];
							$othersFeesValue =  $orderProductDetails[$row]['othersFees'];
							$assignToValue =  $orderProductDetails[$row]['selectAssignTo'];
							
							$insertProductDetails = mysqli_query($conn,"insert into quotation_order_product_details set quotation_id='".$quotation_id."',customer_name='".$customerName."',organization_name='".$organizationName."',product_id='".$productIdKey."',order_quotation_description='".$description."',professional_fees='".$professionalFeesValue."',government_fees='".$governmentFeesValue."',others_fees='".$othersFeesValue."'");
							$counter++;
						}
					} 
					if($insert)
					{
						$updateQuery = mysqli_query($conn,"update counter set quotation_id='".$quotationId."' where id='1'");
					}
					
					if($updateQuery)
					{
						$_SESSION['orderProductDetailsQuotation'] = "";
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