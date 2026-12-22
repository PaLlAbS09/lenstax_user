<?php
	ob_start();
	session_start();
	if(!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id']=="")
	{
		echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=../logout'>";
	}
	else
	{
		include '../base/databaseConnection.php';
	
		$pageUrl = $_POST['pageUrl'];
		$assignBy = $_SESSION['userDataLenstaxCrm']['user_id'];
		$createdDate = date("Y-m-d");
		
		if(isset($_FILES['leadCsvFile']['name']) && $_FILES['leadCsvFile']['name']!="") 
		{
			$uploadFileName = $_FILES['leadCsvFile']['name'];
			$uploadFileTmpName = $_FILES['leadCsvFile']['tmp_name'];
			
			$kaboom = explode(".",$uploadFileName);
			$ext = end($kaboom);
			$ext = strtolower($ext);
			if($ext=="csv")
			{
				$file = fopen($uploadFileTmpName, "r");
				while (($column = fgetcsv($file, 10000, ","))!==FALSE) 
				{
					$pincode = "";
					$location = "";
					$pageName = "";
					$pageTitle = "";
					$pageKeywords = "";
					$pageDescription = "";
					
					$pincode = $column[0];
					$location = $column[1];
					$pageName = $column[2];
					$pageTitle = $column[3];
					$pageKeywords = $column[5];
					$pageDescription = $column[4];
					
					$location = mysqli_real_escape_string($conn,$location);
					$pageName = mysqli_real_escape_string($conn,$pageName);
					$pageTitle = mysqli_real_escape_string($conn,$pageTitle);
					$pageKeywords = mysqli_real_escape_string($conn,$pageKeywords);
					$pageDescription = mysqli_real_escape_string($conn,$pageDescription);
					
					$insert = mysqli_query($conn,"insert into pincode_location_page_details set pincode_number='".$pincode."',location_name='".$location."',page_name='".$pageName."',page_url='".$pageUrl."',page_title='".$pageTitle."',page_keywords='".$pageKeywords."',page_description='".$pageDescription."',created_on='".$createdDate."'");
					if($insert)
					{
						$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
						$logType = "Upload Location Pincode";
						$logDetails = "New Location: ".$location." (Pin Code: ".$pincode.") -is uploaded by: ".$userId;
						$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);
					}
				}
				fclose($file);
				echo '<script>alert("Uploaded Successfully.");location.href="../uploadLocationPincodePage";</script>';
			}
			else
			{
				echo '<script>alert("Please select a CSV file befor submit.");location.href="../uploadLocationPincodePage";</script>';
			}
		}
		else
		{
			echo '<script>alert("Please select a file befor submit.");location.href="../uploadLocationPincodePage";</script>';
		}
	}
?>