<?php 
	ob_start(); 
	session_start();
	include '../base/databaseConnection.php';

	$selectServiceGroup=$_POST["selectServiceGroup"];

	$selectService = mysqli_query($conn,"select * from service_master where service_group='".$selectServiceGroup."'");
	$rowSelectService = mysqli_fetch_array($selectService);

	$selectPeriodDetails = mysqli_query($conn,"select * from period_details where cycle_id='".$rowSelectService['service_period']."'");
	while($rowPeriodDetails = mysqli_fetch_array($selectPeriodDetails))
	{
?>
		<option value="<?php echo $rowPeriodDetails['period_details'];?>" <?php if(isset($_POST['selectPeriod']) && $_POST['selectPeriod']!=""){if($_POST['selectPeriod']==$rowPeriodDetails['period_details']){echo "selected";}}?>><?php echo $rowPeriodDetails['period_details'];?></option>
<?php
	}
?>