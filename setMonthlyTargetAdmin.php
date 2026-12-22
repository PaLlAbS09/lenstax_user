<?php
	ob_start();
	session_start();
	if(!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id']=="")
	{
		echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=logout'>";
	}
	else
	{
		include 'base/databaseConnection.php';
    			
		$mainPageName = "Set Monthly Target";
		$subPageName = "";
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<title>Set Monthly Target | Lenstax</title>
		<link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
		<link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.ico">
		<link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600" rel="stylesheet">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/tables/datatable/datatables.min.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap-extended.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/colors.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/components.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/themes/dark-layout.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/themes/semi-dark-layout.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/core/menu/menu-types/vertical-menu.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/core/colors/palette-gradient.css">
		<link rel="stylesheet" type="text/css" href="assets/css/style.css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
	</head>
	<body class="vertical-layout vertical-menu-modern 2-columns  navbar-floating footer-static" data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
		<?php include 'base/header.php'; ?>
		<?php include 'base/menubar.php'; ?>
		<div class="app-content content">
			<div class="content-overlay"></div>
			<div class="header-navbar-shadow"></div>
			<div class="content-wrapper"> 
				<?php include 'base/breadcrumb.php'; ?>
				<div class="content-header row"></div>
				<div class="content-body">
					<section id="headers">
						<div class="row" id="table-contexual">
	                        <div class="col-12">
	                            <div class="card">
	                                <div class="card-header">
	                                    <h4 class="mb-0">Target List</h4>
                                    	<?php
                                    		$counter = 1;
                                    		$today = date("Y-m-d");
											/*$nextMonthDate = date("Y-m-d",strtotime('+1 month'));*/ 
											$nextMonthDate = date("Y-m-d");
											$nextMonthDateArr = explode("-",$nextMonthDate);
											$presentYear = $nextMonthDateArr[0];
											$presentMonth = $nextMonthDateArr[1];
                                    	?>
	                                </div>
	                                <div class="card-content">
	                                	<div class="card-body card-dashboard">
	                                	<p class="card-text">You can set monthly target for the month of - <?php echo date_format(date_create($nextMonthDate),"F");?></p>
		                                    <div class="table-responsive mt-1">
		                                        <table class="table table-bordered mb-0">
		                                            <thead>
		                                                <tr>
		                                                    <th>#</th>
		                                                    <th>Employee Name</th>
		                                                    <th>Target For Organization</th>
		                                                    <th>Target For Upcoming Organization</th>  
		                                                    <th>Target For Agents</th>
		                                                    <th></th>
		                                                </tr>
		                                            </thead>
		                                            <tbody> 
	                                            	<?php 
	                                            		$selectUser = mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id not in ('1000001','1000029','1000076','1000089') order by user_id asc");
	                                            		while($rowUser = mysqli_fetch_array($selectUser))
	                                            		{
	                                            			$selectOrganization = mysqli_query($conn,"select * from organization_master where dedicated_manager='".$rowUser['user_id']."'");
	                                        				// if(mysqli_num_rows($selectOrganization)>0)
	                                        				// {
	                                        					$targetAmountForOrganization = "0.00";
	                                    						$targetAmountForUpcomingOrganization = "0.00";
	                                    						$targetAmountForAgents = "0.00";

	                                        					$selectMonthlyTarget = mysqli_query($conn,"select * from set_monthly_target where user_id='".$rowUser['user_id']."' and target_year='".$presentYear."' and target_month='".$presentMonth."'");
	                                        					if(mysqli_num_rows($selectMonthlyTarget)==1)
	                                        					{
	                                        						$rowMonthlyTarget = mysqli_fetch_array($selectMonthlyTarget);

	                                        						$targetAmountForOrganization = $rowMonthlyTarget['target_amount_by_admin_org'];
	                                        						$targetAmountForUpcomingOrganization = $rowMonthlyTarget['target_amount_by_admin_upcoming_org'];
	                                        						$targetAmountForAgents = $rowMonthlyTarget['target_amount_by_admin_agent'];
	                                        					}
	                                    			?>
	                                    				<tr>
	                                						<input type="hidden" id="userId<?php echo $counter;?>" value="<?php echo $function->dataEncryption($rowUser['user_id']);?>">
	                                					<?php
	                                						if($rowUser['image_file']=="")
															{
	                                        			?>
		                                                    <td class="p-1">
		                                                        <ul class="list-unstyled users-list m-0  d-flex align-items-center">
		                                                            <li data-toggle="tooltip" data-popup="tooltip-custom" data-placement="bottom" data-original-title="<?php echo $rowUser['first_name']." ".$rowUser['middle_name']." ".$rowUser['last_name'];?>" class="avatar pull-up">
		                                                                <img class="media-object rounded-circle" src="../../../app-assets/images/portrait/small/avatar-s-11.jpg" alt="Avatar" height="30" width="30">
		                                                            </li>
		                                                        </ul>
		                                                    </td>
	                                                    <?php
	                                                    	}
	                                                    	else
	                                                    	{
	                                                    ?>
		                                                    <td class="p-1">
		                                                        <ul class="list-unstyled users-list m-0  d-flex align-items-center">
		                                                            <li data-toggle="tooltip" data-popup="tooltip-custom" data-placement="bottom" data-original-title="<?php echo $rowUser['first_name']." ".$rowUser['middle_name']." ".$rowUser['last_name'];?>" class="avatar pull-up">
		                                                                <img class="media-object rounded-circle" src="userImage/<?php echo $rowUser['image_file'];?>" alt="Avatar" height="30" width="30">
		                                                            </li>
		                                                        </ul>
		                                                    </td>
	                                                    <?php
	                                                		}
	                                                	?> 
		                                                    <td><?php echo $rowUser['first_name']." ".$rowUser['middle_name']." ".$rowUser['last_name'];?></td>
	                                                    	<td><input type="number" class="form-control" value="<?php echo $targetAmountForOrganization;?>" id="targetAmountForOrganization<?php echo $counter;?>"></td>
		                                                    <td><input type="number" class="form-control" value="<?php echo $targetAmountForUpcomingOrganization;?>" id="targetAmountForUpcomingOrganization<?php echo $counter;?>"></td>
		                                                    <td><input type="number" class="form-control" value="<?php echo $targetAmountForAgents;?>" id="targetAmountForAgents<?php echo $counter;?>"></td>
		                                                    <td><input type="button" class="btn btn-success" value="Submit" onclick="updateTargetAmount(<?php echo $counter;?>);"></td>
		                                                </tr>
	                                    			<?php
	                                    					// }
	                                    					$counter++;
	                                            		}
	                                            	?> 
		                                            </tbody>
		                                        </table>
		                                    </div>
	                                    </div>
	                                </div>
	                            </div>
	                        </div>
						</div>
					</section>
				</div>
			</div>
		</div>
		<div class="sidenav-overlay"></div> 
		<div class="drag-target"></div>
		<?php include 'base/footer.php'; ?>
		<script src="app-assets/vendors/js/vendors.min.js"></script>
		<script src="app-assets/vendors/js/tables/datatable/pdfmake.min.js"></script>
		<script src="app-assets/vendors/js/tables/datatable/vfs_fonts.js"></script>
		<script src="app-assets/vendors/js/tables/datatable/datatables.min.js"></script>
		<script src="app-assets/vendors/js/tables/datatable/datatables.buttons.min.js"></script>
		<script src="app-assets/vendors/js/tables/datatable/buttons.html5.min.js"></script>
		<script src="app-assets/vendors/js/tables/datatable/buttons.print.min.js"></script>
		<script src="app-assets/vendors/js/tables/datatable/buttons.bootstrap.min.js"></script>
		<script src="app-assets/vendors/js/tables/datatable/datatables.bootstrap4.min.js"></script>
		<script src="app-assets/js/core/app-menu.js"></script>
		<script src="app-assets/js/core/app.js"></script>
		<script src="app-assets/js/scripts/components.js"></script>
		<script src="app-assets/js/scripts/datatables/datatable.js"></script>
		<script>
			function updateTargetAmount(x) 
			{
				userId = document.getElementById("userId"+x).value;
				targetAmountForOrganization = document.getElementById("targetAmountForOrganization"+x).value;
				targetAmountForUpcomingOrganization = document.getElementById("targetAmountForUpcomingOrganization"+x).value;
				targetAmountForAgents = document.getElementById("targetAmountForAgents"+x).value;
				
				if(userId=="")
				{
					alert("Error In Organization Id.");
					return;
				}
				else if(targetAmountForOrganization=="" || targetAmountForOrganization<0)
				{
					alert("Please Provide Correct Target Amount.");
					return;
				}
				else if(targetAmountForUpcomingOrganization=="" || targetAmountForUpcomingOrganization<0)
				{
					alert("Please Provide Correct Target Amount.");
					return;
				}
				else if(targetAmountForAgents=="" || targetAmountForAgents<0)
				{
					alert("Please Provide Correct Target Amount.");
					return;
				}
				else
				{
					var datastring="targetAmountForOrganization="+targetAmountForOrganization+"&targetAmountForUpcomingOrganization="+targetAmountForUpcomingOrganization+"&targetAmountForAgents="+targetAmountForAgents+"&role=updateTargetAmount&userId="+userId;
					$.ajax({
						url: "backendFilesFolders/updateTargetAmountBackend",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Target Has Been Set Successfully.");
								location.reload();
							}
							else
							{
								alert("Error In Database.");
								return;
							}
						}
					});
				}
			} 
			function updateTargetAmountEmployee(x) 
			{
				organizationId = document.getElementById("organizationId"+x).value;
				targetAmountEmployee = document.getElementById("targetAmountEmployee"+x).value;
				
				if(organizationId=="")
				{
					alert("Error In Organization Id.");
					return;
				}
				else if(targetAmountEmployee=="" || targetAmountEmployee<0)
				{
					alert("Please Provide Correct Target Amount.");
					return;
				}
				else
				{
					var datastring="targetAmountEmployee="+targetAmountEmployee+"&role=updateTargetAmountEmployee&organizationId="+organizationId;
					$.ajax({
						url: "backendFilesFolders/updateTargetAmountBackend",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Target Has Been Reset Successfully.");
								location.reload();
							}
							else
							{
								alert("Error In Database.");
								return;
							}
						}
					});
				}
			}
			function requestResetWallet(x) 
			{
				receivedAmount = document.getElementById("receivedAmount"+x).value;
				rowWalletId = document.getElementById("rowWalletId"+x).value;
				
				if(receivedAmount=="")
				{
					alert("Please Provide Received Amount.");
					return;
				}
				else if(rowWalletId=="")
				{
					alert("Please Provide Row ID.");
					return;
				}
				else
				{
					var datastring="receivedAmount="+receivedAmount+"&rowWalletId="+rowWalletId;
					$.ajax({
						url: "backendFilesFolders/accountsApprovalBackend", 
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Accounts Has Been Reset Successfully.");
								location.reload();
							}
							else
							{
								alert("Error In Database.");
								return;
							}
						}
					});
				}
			}
		</script>
		<script type="text/javascript">
		    $(document).ready(function () {
			    $('#myTable').DataTable({
			        paging: false
			    });
			});
		</script>
	</body>
</html> 
<?php
	}
?> 