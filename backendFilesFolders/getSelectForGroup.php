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

		$statusRole = $_POST['statusRole'];
		$selectType = $_POST['selectType'];

		if($statusRole=='selectServiceOrderGroup')
		{
			if($selectType=="Service")
			{
				echo "<option value=''>Select Service Group </option>";
				$selectServiceGroupMaster = mysqli_query($conn,"select id,service_group_name from service_group_master");
				while($rowServiceGroupMaster = mysqli_fetch_array($selectServiceGroupMaster))
				{
					echo "<option value='".$rowServiceGroupMaster['id']."'>".$rowServiceGroupMaster['service_group_name']."</option>";
				}
			}
			else if($selectType=="Order")
			{
				echo "<option value=''>Select Order Group </option>";
				$selectOrderGroupMaster = mysqli_query($conn,"select group_id,group_name from product_group_master");
				while($rowOrderGroupMaster = mysqli_fetch_array($selectOrderGroupMaster))
				{
					echo "<option value='".$rowOrderGroupMaster['group_id']."'>".$rowOrderGroupMaster['group_name']."</option>";
				}
			}
			else
			{
				echo "<option value=''>No Record Found </option>";
			}
		}
		else if($statusRole=='selectServiceOrder')
		{
			if($selectType=="Service")
			{
				echo "<option value=''>Select Service </option>";
				$selectServiceMaster = mysqli_query($conn,"select id,service_name from service_master where service_group='".$_POST['selectServiceOrderGroup']."'");
				while($rowServiceMaster = mysqli_fetch_array($selectServiceMaster))
				{
					echo "<option value='".$rowServiceMaster['id']."'>".$rowServiceMaster['service_name']."</option>";
				}
			}
			else if($selectType=="Order")
			{
				echo "<option value=''>Select Order </option>";
				$selectOrderMaster = mysqli_query($conn,"select product_id,product_name from product_master where group_id='".$_POST['selectServiceOrderGroup']."'");
				while($rowOrderMaster = mysqli_fetch_array($selectOrderMaster))
				{
					echo "<option value='".$rowOrderMaster['product_id']."'>".$rowOrderMaster['product_name']."</option>";
				}
			}
			else
			{
				echo "<option value=''>No Record Found </option>"; 
			}
		}
		else
		{
			echo "<option value=''>No Record Found </option>";
		}
	} 
?>