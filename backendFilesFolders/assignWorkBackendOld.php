<?php
	ob_start();
	session_start();
	if(!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id']=="")
	{
		echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=../logout'>";
	}
	else
	{         
		/* CRM DATABASE CONNECTION STARTS */
        include 'databaseConnection.php'; 
        if(in_array(130, $user_roles))
		{
            $date = $_POST['date'];  
            $assignFor = $_POST['assignFor'];  
            $workDescriptiom = mysqli_real_escape_string($conn,$_POST['workDescriptiom']);
            $selectUserId = $_POST['selectUserId'];

            $temp = 0;

            if($assignFor == 'Lenstax')
            {
                $tableName = 'lenstax_work_details_table';
            }
            else if($assignFor == 'Lenspedia')
            {
                $tableName = 'lenspedia_work_details_table';
            }
            else if($assignFor == 'LenspediaMemes')
            {
                $tableName = 'lenspediamemes_work_details_table';
            }
            else if($assignFor == 'PurifyLooks')
            {
                $tableName = 'purifylooks_work_details_table';
            }
            else if($assignFor == 'Ticto')
            {
                $tableName = 'ticto_work_details_table';
            }

            if($selectUserId[0]=="ALL")
            {
                $selectUser = mysqli_query($conn,"select user_id from user_table where status='ACTIVE'");
                while($rowUser = mysqli_fetch_array($selectUser))
                {
                    $insertWorkAssignDetails = mysqli_query($conn,"insert into ".$tableName." set work_details_by_admin='".$workDescriptiom."',work_given_date='".date('Y-m-d')."',target_date='".$date."',assign_to='".$rowUser['user_id']."',assign_by='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
                }			
            }
            else
            {
                $arrayCount = count($selectUserId);
                while($temp<$arrayCount)
                {
                    $insertWorkAssignDetails = mysqli_query($conn,"insert into ".$tableName." set work_details_by_admin='".$workDescriptiom."',work_given_date='".date('Y-m-d')."',target_date='".$date."',assign_to='".$selectUserId[$temp]."',assign_by='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
                    $temp++;
                }
            }

            if($insertWorkAssignDetails)
            {
                echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=../assignWork?errMsg=Assign Work Successfully.'>";
            }
            else
            {
                echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=../assignWork?errMsg=Error In Assign Work Details Table.'>";
            }
        }
        else
        {
            echo "<script>alert('You Dont Have Permission To Access This Module.');location.href='../index';</script>";
        }
	}
?>