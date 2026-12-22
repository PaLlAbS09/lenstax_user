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
		if($_SESSION['userDataLenstaxCrm']['user_id'] == '1000001' || in_array(130, $user_roles))
		{
			$errMsg = '';
			if(isset($_GET['errMsg']) && $_GET['errMsg']!="")
			{
				$errMsg = '<p class="text-success">'.$_GET['errMsg'].'</p>';
			}
			$mainPageName = "Dashboard";
			$subPageName = "Edit Assign Work";

            // Fetch Data
            $id = $function->dataDecryption($_GET['id']);
            $platform = $_GET['platform'];
            
            $tableName = '';
            switch($platform) {
                case 'Lenstax': $tableName = 'lenstax_work_details_table'; break;
                case 'Lenspedia': $tableName = 'lenspedia_work_details_table'; break;
                case 'LenspediaMemes': $tableName = 'lenspediamemes_work_details_table'; break;
                case 'PurifyLooks': $tableName = 'purifylooks_work_details_table'; break;
                case 'Ticto': $tableName = 'ticto_work_details_table'; break;
                case 'Gaaoo': $tableName = 'gaaoo_work_details_table'; break;
                case 'Eveningdesk': $tableName = 'eveningdesk_work_details_table'; break;
                default: $tableName = 'lenstax_work_details_table'; break;
            }

            $query = mysqli_query($conn, "SELECT * FROM $tableName WHERE id='$id'");
            $data = mysqli_fetch_assoc($query);
            
            if(!$data) {
                echo "<script>alert('Record not found or deleted.'); window.close();</script>";
                exit;
            }

            $targetDate = $data['target_date'];
            $userId = $data['assign_to'];
            $workDetailsStr = $data['work_details_by_admin'];
            $slot1 = $data['work_slot_1'];
            $slot2 = $data['work_slot_2'];
            $slot3 = $data['work_slot_3'];
            $slot4 = $data['work_slot_4'];
            $slot5 = $data['work_slot_5'];

            // Parse work details
            $workItems = [];
            $parts = explode(',<br> ', $workDetailsStr);
            foreach($parts as $part) {
                if(preg_match('/<b>(.*?)<\/b>(?::\s*(.*))?/', $part, $matches)) {
                    $workItems[] = [
                        'platform' => $platform,
                        'description' => $matches[1],
                        'count' => isset($matches[2]) ? $matches[2] : ''
                    ];
                }
            }
            $workItemsJson = json_encode($workItems);

            // Fetch User Name
            $userQuery = mysqli_query($conn, "SELECT * FROM user_table WHERE user_id='$userId'");
            $userData = mysqli_fetch_assoc($userQuery);
            $userName = $userData['first_name'] . " " . $userData['last_name'];

			// Fetch work descriptions for the dropdown
            $workDescriptionsQuery = mysqli_query($conn, "SELECT id, platform, work_description FROM work_description_master ORDER BY platform, work_description");
            $workDescriptionsByPlatform = [];
            while($row = mysqli_fetch_assoc($workDescriptionsQuery)) 
            {
                $workDescriptionsByPlatform[$row['platform']][] = [
                    'description' => $row['work_description']
                ];
            }
            $workDescriptionsJson = json_encode($workDescriptionsByPlatform);

?> 
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<meta name="author" content="Lenstax">
		<title><?php echo $subPageName;?> | Lenstax</title>
		<link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
		<link rel="shortcut icon" type="image/x-icon" href="./app-assets/images/ico/favicon.ico">
		<link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600" rel="stylesheet">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/forms/select/select2.min.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap-extended.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/colors.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/components.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/themes/dark-layout.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/themes/semi-dark-layout.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/core/menu/menu-types/vertical-menu.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/core/colors/palette-gradient.css">
		<link rel="stylesheet" type="text/css" href="assets/css/style.css">
	</head> 
	<body class="vertical-layout vertical-menu-modern 2-columns  navbar-floating footer-static" data-open="click" data-menu="vertical-menu-modern" data-col="2-columns"> 
		<?php include 'base/header.php'; ?>
		<?php include 'base/menubar.php'; ?>
		<div class="app-content content">
			<div class="content-overlay"></div>
			<div class="header-navbar-shadow"></div>
			<div class="content-wrapper">
				<?php include 'base/breadcrumb.php'; ?>
				<div class="content-body">
					<section class="basic-select2">
                        <div class="row match-height">
                            <div class="col-md-12 col-12"> 
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title">Edit Assigned Work</h4>
                                        <?php echo $errMsg;?> 
                                    </div> 
                                    <div class="card-content">
                                        <div class="card-body">
                                            <form class="form form-horizontal" id="formId" action="backendFilesFolders/editAssignWorkBackend" method="POST">
                                                <input type="hidden" name="original_id" value="<?php echo $id; ?>">
                                                <input type="hidden" name="original_platform" value="<?php echo $platform; ?>">
                                                <input type="hidden" name="userId" value="<?php echo $userId; ?>">
                                                <input type="hidden" name="date" value="<?php echo $targetDate; ?>">

                                                <div class="form-body" id="assignWorkContainer">
                                                    <div class="row mb-2">
                                                        <div class="col-6">
                                                            <strong>User:</strong> <?php echo $userName; ?>
                                                        </div>
                                                        <div class="col-6">
                                                            <strong>Target Date:</strong> <?php echo date('d M Y', strtotime($targetDate)); ?>
                                                        </div>
                                                    </div>

                                                    <div class="row mb-3 bg-light p-1 rounded border">
                                                        <div class="col-12 mb-1"><strong class="text-primary"><i class="feather icon-clock"></i> Edit Work Timeline:</strong></div>
                                                        <div class="col-md-6 mb-1">
                                                            <div class="input-group input-group-sm">
                                                                <div class="input-group-prepend"><span class="input-group-text bg-primary text-white" style="width:100px">1st 2 Hrs</span></div>
                                                                <input type="text" class="form-control" name="slot1" value="<?php echo htmlspecialchars($slot1); ?>">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 mb-1">
                                                            <div class="input-group input-group-sm">
                                                                <div class="input-group-prepend"><span class="input-group-text bg-primary text-white" style="width:100px">2nd 2 Hrs</span></div>
                                                                <input type="text" class="form-control" name="slot2" value="<?php echo htmlspecialchars($slot2); ?>">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 mb-1">
                                                            <div class="input-group input-group-sm">
                                                                <div class="input-group-prepend"><span class="input-group-text bg-primary text-white" style="width:100px">3rd 2 Hrs</span></div>
                                                                <input type="text" class="form-control" name="slot3" value="<?php echo htmlspecialchars($slot3); ?>">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 mb-1">
                                                            <div class="input-group input-group-sm">
                                                                <div class="input-group-prepend"><span class="input-group-text bg-primary text-white" style="width:100px">4th 2 Hrs</span></div>
                                                                <input type="text" class="form-control" name="slot4" value="<?php echo htmlspecialchars($slot4); ?>">
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="input-group input-group-sm">
                                                                <div class="input-group-prepend"><span class="input-group-text bg-dark text-white" style="width:100px">Summary</span></div>
                                                                <textarea class="form-control" name="slot5" rows="2"><?php echo htmlspecialchars($slot5); ?></textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- Dynamic fields will be appended here -->
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-8 offset-md-5">
                                                        <button type="button" id="addMore" class="btn btn-outline-success round mr-1 mb-1 waves-effect waves-light" onclick="addWorkAssign()"><span><i class="feather icon-plus"></i></span>Add Work</button>
                                                        <button type="button" onclick="assignWork();" id="submitButton" class="btn bg-gradient-success mr-1 mb-1 waves-effect waves-light">Update</button>
                                                    </div>
                                                </div>
                                            </form>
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
        <script src="app-assets/vendors/js/forms/select/select2.full.min.js"></script>
        <script src="app-assets/js/core/app-menu.js"></script>
        <script src="app-assets/js/core/app.js"></script>
        <script src="app-assets/js/scripts/components.js"></script>
        <script src="app-assets/js/scripts/forms/select/form-select2.js"></script>		
		<script>
            const workDescriptionsByPlatform = <?php echo $workDescriptionsJson; ?>;
            const existingWorkItems = <?php echo $workItemsJson; ?>;
            let assignCount = 1;

            $(document).ready(function() {
                if(existingWorkItems.length > 0) {
                    existingWorkItems.forEach(item => {
                        addWorkAssign(item.platform, item.description, item.count);
                    });
                } else {
                    addWorkAssign('<?php echo $platform; ?>', '', '');
                }
            });

            function addWorkAssign(platform = '', description = '', count = '') {
                let rowId = `assignRow_${assignCount}`;
                let platformOptions = `
                    <option value="Lenstax" ${platform === 'Lenstax' ? 'selected' : ''}>Lenstax</option>
                    <option value="Lenspedia" ${platform === 'Lenspedia' ? 'selected' : ''}>Lenspedia</option>
                    <option value="LenspediaMemes" ${platform === 'LenspediaMemes' ? 'selected' : ''}>LenspediaMemes</option>
                    <option value="PurifyLooks" ${platform === 'PurifyLooks' ? 'selected' : ''}>PurifyLooks</option>
                    <option value="Ticto" ${platform === 'Ticto' ? 'selected' : ''}>Ticto</option>
                    <option value="Gaaoo" ${platform === 'Gaaoo' ? 'selected' : ''}>Gaaoo</option>
                    <option value="Eveningdesk" ${platform === 'Eveningdesk' ? 'selected' : ''}>Eveningdesk</option>
                `;

                $('#assignWorkContainer').append(`
                    <div class="row dynamic-field mb-1" id="${rowId}">
                        <div class="col-3">
                            <select class="select2 form-control platform-select" name="assignFor[]" onchange="updateWorkDescriptions('${rowId}')">
                                <option value="">Select Platform</option>
                                ${platformOptions}
                            </select>
                        </div>
                        <div class="col-6">
                            <select class="select2 form-control work-description-select" name="workDescriptiom[]">
                                <option value="${description}" selected>${description}</option>
                            </select>
                        </div>
                        <div class="col-2">
                            <input type="text" class="form-control" name="workNumber[]" value="${count}" placeholder="Count / Message">
                        </div>
                        <div class="col-1 text-center">
                            <button type="button" class="btn btn-danger btn-sm" onclick="removeVariantRow('${rowId}')"><i class="feather icon-trash-2"></i></button>
                        </div>
                    </div>
                `);
                
                updateWorkDescriptions(rowId, description);
                assignCount++;
                $('.select2').select2();
            }

            function updateWorkDescriptions(rowId, selectedDesc = '') {
                const platformSelect = $(`#${rowId} .platform-select`);
                const descriptionSelect = $(`#${rowId} .work-description-select`);
                const selectedPlatform = platformSelect.val();

                descriptionSelect.empty();
                descriptionSelect.append('<option value="">Select Description</option>');

                if (selectedPlatform && workDescriptionsByPlatform[selectedPlatform]) {
                    workDescriptionsByPlatform[selectedPlatform].forEach(item => {
                        let isSelected = item.description === selectedDesc ? 'selected' : '';
                        descriptionSelect.append(`<option value="${item.description}" ${isSelected}>${item.description}</option>`);
                    });
                }
            }

            function removeVariantRow(rowId) {
                $('#' + rowId).remove();
            }

			function assignWork() {
				document.getElementById("submitButton").disabled = true;
				document.getElementById("formId").submit();
			}
		</script>
	</body>
</html>
<?php
		}
		else
		{
			echo "<script>alert('You Dont Have Permission To Access This Module.');location.href='index';</script>";
		}
	}
?>