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
    	if(in_array(32, $user_roles))
		{		
			$mainPageName = "Manage Organization";
			$subPageName = "My Organization";

			$org_id = $function->dataDecryption($_GET['value']);
			$org_cat = mysqli_query($conn,"select * from organization_master where organization_id='$org_id'");
			while($org_data = mysqli_fetch_assoc($org_cat))
			{
				$org_name = $org_data['organization_name'];
				$org_cust = $org_data['customer_id'];
				$org_branch = $org_data['branch_id'];
				$org_address = $org_data['organization_address']; 
				$organization_cin = $org_data['organization_cin'];
				$organization_pan = $org_data['organization_pan'];
				$organization_gst = $org_data['organization_gst'];
				$organization_tan = $org_data['organization_tan'];
				$organization_pfr = $org_data['organization_pfr'];
				$organization_esicr = $org_data['organization_esicr'];
				$organization_ptax = $org_data['organization_ptax'];
				$organization_type = $org_data['organization_type'];
				$organization_nature = $org_data['organization_nature'];
				$organization_group = $org_data['organization_group'];
				$organization_gst_type = $org_data['organization_gst_type'];
				$is_gst_audited = $org_data['is_gst_audited'];
				$based_on_positivity = $org_data['based_on_positivity'];
				$based_on_lead = $org_data['based_on_lead'];
				$create_by = $org_data['create_by'];
				$create_on = $org_data['create_on'];
				$dedicated_manager = $org_data['dedicated_manager']; 
				$relationship_manager = $org_data['relationship_manager']; 
				$opening_balance = $org_data['opening_balance']-$org_data['deducted_amount']; 
				$organization_remarks = $org_data['organization_remarks'];  
				$organization_lead_status = $org_data['based_on_lead'];  
			} 

			// Calculate Total Due Bill Amount
			$totalDueAmount = 0;
			$selectPaymentDue = mysqli_query($conn, "SELECT * FROM payment_details WHERE organization_id='".$org_id."' ORDER BY id DESC");
			if ($selectPaymentDue) {
				while($rowPaymentDue = mysqli_fetch_array($selectPaymentDue)) {
					if($rowPaymentDue['total_professional_fees'] != $rowPaymentDue['paid_professional_fees']) {
						$totalDueAmount += ($rowPaymentDue['total_professional_fees'] - $rowPaymentDue['paid_professional_fees']);
					}
					if($rowPaymentDue['govt_fees'] != $rowPaymentDue['paid_govt_fees']) {
						$totalDueAmount += ($rowPaymentDue['govt_fees'] - $rowPaymentDue['paid_govt_fees']);
					}
					if($rowPaymentDue['other_fees'] != $rowPaymentDue['paid_other_fees']) {
						$totalDueAmount += ($rowPaymentDue['other_fees'] - $rowPaymentDue['paid_other_fees']);
					}
				}
			}
			
			$selectBranch = mysqli_query($conn, "select branch_name from branch_details where status='Active' and branch_id='".$org_branch."'");
			while($rowBranch = mysqli_fetch_array($selectBranch))
			{
				$branch_name = $rowBranch['branch_name'];
			}

			$spoc_select = mysqli_query($conn,"select * from customer_master where customer_id='".$org_cust."'");
			while($spoc_data = mysqli_fetch_assoc($spoc_select))
			{
				$first_name = $spoc_data['first_name'];
				$last_name = $spoc_data['last_name'];
				$middle_name = $spoc_data['middle_name'];
				$email = $spoc_data['email'];
				$mobile = $spoc_data['mobile'];
				$whatsapp = $spoc_data['whatsapp'];
				$address = $spoc_data['address'];
				$status = $spoc_data['block_status'];
			}

			$userSelect = mysqli_query($conn,"select * from user_table where user_id='".$dedicated_manager."'");
			while($userData = mysqli_fetch_assoc($userSelect))
			{
				$first_nameDM = $userData['first_name'];
				$last_nameDM = $userData['last_name'];
				$middle_nameDM = $userData['middle_name'];
			} 
?>
<!DOCTYPE html> 
<html class="loading" lang="en" data-textdirection="ltr">
	<head> 
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<meta name="author" content="Lenstax">
		<title>Manage Organization | Lenstax</title>
		<link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
		<link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.ico">
		<link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600" rel="stylesheet">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/plugins/forms/validation/form-validation.css">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/forms/select/select2.min.css">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/pickers/pickadate/pickadate.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap-extended.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/colors.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/components.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/themes/dark-layout.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/themes/semi-dark-layout.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/core/menu/menu-types/vertical-menu.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/core/colors/palette-gradient.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/pages/app-user.css">
		<link rel="stylesheet" type="text/css" href="assets/css/style.css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.0/css/all.min.css" />
		<script src="https://cdn.ckeditor.com/4.6.2/full/ckeditor.js"></script> 
		<style type="text/css">
        .blink-span {
            animation: pulse-subtle 3s ease-in-out infinite;
            color: #ff4d4d;
            font-family: 'Montserrat', sans-serif;
        }
        .chip-blink {
            animation: pulse-subtle 2s ease-in-out infinite;
        }
        @keyframes pulse-subtle {
            0% { opacity: 1; }
            50% { opacity: 0.7; }
            100% { opacity: 1; }
        }
        .gradient-attractive-danger {
            background: linear-gradient(135deg, #ff0844 0%, #ffb199 100%) !important;
            box-shadow: 0 8px 20px rgba(255, 8, 68, 0.3) !important;
            border: none !important;
            transition: all 0.3s ease;
            display: inline-flex !important;
            align-items: center;
        }
        .gradient-attractive-danger:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 12px 25px rgba(255, 8, 68, 0.5) !important;
        }
        .due-bill-text { font-size: 1rem; font-weight: 600; color: #fff !important; }
        .due-bill-amount { font-size: 1.25rem; font-weight: 900; margin-left: 8px; color: #fff !important; text-shadow: 0 2px 4px rgba(0,0,0,0.2); }
        .card-3d {
            background: #ffffff;
            border-radius: 20px;
            border: none;
            box-shadow: 0 10px 40px rgba(0,0,0,0.06);
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            overflow: hidden;
        }
        .card-3d:hover {
            box-shadow: 0 15px 50px rgba(0,0,0,0.1);
        }
        .card-3d > .card-header {
            background: linear-gradient(120deg, #ffffff 0%, #f8f9fa 100%);
            border-bottom: 1px solid rgba(0,0,0,0.05);
            padding: 20px 25px;
        }
        .chip-3d {
            border-radius: 12px;
            padding: 8px 16px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            color: #fff;
            display: inline-flex;
            align-items: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            position: relative;
            overflow: hidden;
        }
        .chip-3d::after {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 50%; height: 100%;
            background: linear-gradient(to right, rgba(255,255,255,0) 0%, rgba(255,255,255,0.3) 50%, rgba(255,255,255,0) 100%);
            transform: skewX(-25deg);
            animation: shine 4s infinite;
        }
        @keyframes shine {
            0% { left: -100%; }
            20% { left: 200%; }
            100% { left: 200%; }
        }
        .chip-3d:hover {
            transform: translateY(-3px) scale(1.03);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        .nav-tabs .nav-item .nav-link {
            border-radius: 50px;
            padding: 10px 20px;
            font-weight: 600;
            color: #6e6b7b;
            border: 1px solid transparent;
            background: #ffffff;
            box-shadow: 0 4px 10px rgba(0,0,0,0.04);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-right: 10px;
            margin-bottom: 10px;
        }
        .nav-tabs .nav-item .nav-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.08);
            color: #7367F0;
            border-color: rgba(115, 103, 240, 0.3);
        }
        .nav-tabs .nav-item .nav-link.active {
            background: linear-gradient(135deg, #7367F0 0%, #CE9FFC 100%);
            color: white !important;
            box-shadow: 0 8px 20px rgba(115, 103, 240, 0.4);
            border: none;
            transform: translateY(-2px);
        }
        .nav-tabs {
            border-bottom: none;
            padding: 15px 20px;
            background: #fafafc;
            border-radius: 15px;
            margin: 0 20px 20px 20px;
        }
        .gradient-danger { background: linear-gradient(135deg, #ea5455 0%, #feb692 100%); box-shadow: 0 4px 15px rgba(234,84,85,0.3); }
        .gradient-warning { background: linear-gradient(135deg, #ff9f43 0%, #ffc371 100%); box-shadow: 0 4px 15px rgba(255,159,67,0.3); }
        .gradient-success { background: linear-gradient(135deg, #28c76f 0%, #81fbb8 100%); box-shadow: 0 4px 15px rgba(40,199,111,0.3); color: #fff !important; }
        .gradient-info { background: linear-gradient(135deg, #00c6ff 0%, #0072ff 100%); box-shadow: 0 4px 15px rgba(0,198,255,0.3); }
        .chip-3d .chip-text { color: white; font-weight: 600; }
        .chip-3d .avatar-content { background: rgba(255,255,255,0.2) !important; border-radius: 8px; font-weight: bold; backdrop-filter: blur(4px); color: white !important; }
        .table-3d {
            border-collapse: separate;
            border-spacing: 0 10px;
            width: 100%;
        }
        .table-3d thead th {
            border: none;
            background: transparent;
            color: #b9b9c3;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 1px;
            padding: 10px 15px;
            font-weight: 700;
        }
        .table-3d tbody tr {
            background: #fff;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            border-radius: 12px;
            transition: all 0.3s ease;
        }
        .table-3d tbody tr:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
            z-index: 2;
            position: relative;
        }
        .table-3d tbody td {
            border: none;
            vertical-align: middle;
            padding: 15px;
            text-align: center;
            color: #5e5873;
            font-weight: 500;
        }
        .table-3d tbody td:first-child { border-top-left-radius: 12px; border-bottom-left-radius: 12px; }
        .table-3d tbody td:last-child { border-top-right-radius: 12px; border-bottom-right-radius: 12px; }
        .table-3d tbody tr.table-danger { background: linear-gradient(90deg, #fff5f5 0%, #ffffff 100%); border-left: 4px solid #ea5455; }
        .table-3d tbody tr.table-success { background: linear-gradient(90deg, #f6fff8 0%, #ffffff 100%); border-left: 4px solid #28c76f; }
        .header-3d {
            background: linear-gradient(135deg, #7367F0 0%, #CE9FFC 100%);
            color: white;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(115, 103, 240, 0.3);
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        .header-3d-alt {
            background: linear-gradient(135deg, #00c6ff 0%, #0072ff 100%);
            color: white;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(0, 198, 255, 0.3);
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        .modal-content {
            border-radius: 15px;
            border: none;
            box-shadow: 0 15px 50px rgba(0,0,0,0.2);
        }
        .form-control {
            border-radius: 8px;
            padding: 10px 15px;
            border: 1px solid #d8d6de;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            box-shadow: 0 0 10px rgba(115,103,240,0.2);
            border-color: #7367F0;
        }
		body.glass-dark-mode .dark-card-header{
			background: linear-gradient(120deg, #0f172a 0%, #d6d6d6 100%) !important;
		}
		body.glass-dark-mode .dark-nav-tab{
			background: #fafafc00;
		}
		body.glass-dark-mode .dark-nav-item .nav-link{
			background: #06090e24 !important;
		}
		body.glass-dark-mode .dark-nav-item .nav-link.active {
			background: linear-gradient(135deg, #7367F0 0%, #CE9FFC 100%) !important;
		}
		.fontSize{
			font-size: 1.3rem !important;
		}
		.dark-nav-item .nav-link{
			font-size: 1.2rem !important;
		}
		</style>
	</head>
	<body class="vertical-layout vertical-menu-modern 2-columns  navbar-floating footer-static  " data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
		<?php include 'base/header.php'; ?>
		<?php include 'base/menubar.php'; ?>
		<div class="app-content content">
			<div class="content-overlay"></div>
			<div class="header-navbar-shadow"></div>
			<div class="content-wrapper">
				<?php include 'base/breadcrumb.php'; ?>
				<div class="content-header row"></div>
				<div class="content-body">
					<section class="users-edit">
						<div class="card card-3d">
							<div class="card-header dark-card-header">
								<h4 class="card-title">Manage Organization
								<?php 
									if($organization_type=="Company")
									{
										$selectNumRowsDINNumber = mysqli_num_rows(mysqli_query($conn,"select * from organization_din_number_details where organization_id='".$org_id."'"));
										if($selectNumRowsDINNumber==0)
										{
								?>
										 | <span class="blink-span"><b>DIN Not Updated!!! Please Update.</b></span>
								<?php
										}
									}
								?>
								</h4>
								<a href="#" data-toggle="modal" data-target="#exampleModalScrollable1" style="width: 575px;">
									<div class="chip chip-3d gradient-attractive-danger mr-1 chip-blink" style="border-radius: 6px !important; padding: 12px 20px; width: 95%;">
										<div class="chip-body d-flex align-items-center p-0">
											<!-- <div class="avatar m-0 mr-1">
												<div class="avatar-content" style="width: 38px; height: 38px; font-weight: bold; display: flex; align-items: center; justify-content: center; font-size: 1.1rem;">
													DB
												</div>
											</div> -->
											<span class="chip-text due-bill-text mb-0" style="font-size:18px;">Due Bill (পেমেন্ট তুলতে হবে) - <span class="due-bill-amount">₹<?php echo number_format($totalDueAmount, 2); ?></span></span> 
										</div>
									</div>
								</a>
							</div> 
							<div class="card-content">
								<div class="card-body">
									<p class="mt-1">
										<a href="manageOrganization?activeTab=information&value=<?php echo $_GET['value'];?>" target="_blank">
	                                        <div class="chip chip-3d gradient-danger mr-1">
	                                            <div class="chip-body">
	                                                <div class="avatar">
	                                                    <div class="avatar-content">
	                                                        MO
	                                                    </div>
	                                                </div>
	                                                <span class="chip-text fontSize">Manage Organization</span> 
	                                            </div>
	                                        </div>
	                                    </a>
										<a href="organizationLedger?value=<?php echo $_GET['value'];?>" target="_blank">
	                                        <div class="chip chip-3d gradient-warning mr-1">
	                                            <div class="chip-body">
	                                                <div class="avatar">
	                                                    <div class="avatar-content">
	                                                        VL
	                                                    </div>
	                                                </div>
	                                                <span class="chip-text fontSize">View Ledger</span>
	                                            </div>
	                                        </div>
	                                    </a> 
                                    <?php 
                                    	if($dedicated_manager==$_SESSION['userDataLenstaxCrm']['user_id'] || $relationship_manager==$_SESSION['userDataLenstaxCrm']['user_id'] || $_SESSION['userDataLenstaxCrm']['user_role']==1)
                                    	{
                                    ?> 
										<a href="makePayment?value=<?php echo $_GET['value'];?>" target="_blank">
	                                        <div class="chip chip-3d gradient-success mr-1">
	                                            <div class="chip-body">
	                                                <div class="avatar">
	                                                    <div class="avatar-content">
	                                                        MI
	                                                    </div>
	                                                </div>
	                                                <span class="chip-text fontSize">Make Invoice</span>
	                                            </div>
	                                        </div>
	                                    </a>
										<a href="makeDueBill?value=<?php echo $_GET['value'];?>" target="_blank">
	                                        <div class="chip chip-3d gradient-info mr-1">
	                                            <div class="chip-body">
	                                                <div class="avatar">
	                                                    <div class="avatar-content">
	                                                        DB
	                                                    </div>
	                                                </div>
	                                                <span class="chip-text fontSize">Make Due Bill</span> 
	                                            </div>
	                                        </div>
	                                    </a>
                                    <?php 
                                    	}
                                    ?>
                                    	<a href="#" data-toggle="modal" data-target="#exampleModalScrollable1">
	                                        <div class="chip chip-3d gradient-danger mr-1">
	                                            <div class="chip-body">
	                                                <div class="avatar">
	                                                    <div class="avatar-content">
	                                                        MI
	                                                    </div>
	                                                </div>
	                                                <span class="chip-text fontSize">Make Invoice Instruction</span> 
	                                            </div>
	                                        </div>
	                                    </a>
	                                    <div class="modal fade" id="exampleModalScrollable1" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-scrollable" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header bg-danger">
                                                        <h5 class="modal-title" id="exampleModalScrollableTitle">Make Invoice Instruction</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p> Biscuit powder jelly beans. Lollipop candy canes croissant icing chocolate cake. Cake fruitcake
                                                            powder pudding pastry.</p>

                                                        <p>Tootsie roll oat cake I love bear claw I love caramels caramels halvah chocolate bar. Cotton
                                                            candy
                                                            gummi bears pudding pie apple pie cookie. Cheesecake jujubes lemon drops danish dessert I love
                                                            caramels powder.</p>

                                                        <p> Chocolate cake icing tiramisu liquorice toffee donut sweet roll cake. Cupcake dessert icing
                                                            dragée
                                                            dessert. Liquorice jujubes cake tart pie donut. Cotton candy candy canes lollipop liquorice
                                                            chocolate marzipan muffin pie liquorice.
                                                        </p>
                                                        <p> Powder cookie jelly beans sugar plum ice cream. Candy canes I love powder sugar plum tiramisu.
                                                            Liquorice pudding chocolate cake cupcake topping biscuit. Lemon drops apple pie sesame snaps
                                                            tootsie
                                                            roll carrot cake soufflé halvah.
                                                            Biscuit powder jelly beans. Lollipop candy canes croissant icing chocolate cake. Cake fruitcake
                                                            powder pudding pastry.</p>

                                                        <p>Tootsie roll oat cake I love bear claw I love caramels caramels halvah chocolate bar. Cotton
                                                            candy
                                                            gummi bears pudding pie apple pie cookie. Cheesecake jujubes lemon drops danish dessert I love
                                                            caramels powder.</p>

                                                        <p> Chocolate cake icing tiramisu liquorice toffee donut sweet roll cake. Cupcake dessert icing
                                                            dragée
                                                            dessert. Liquorice jujubes cake tart pie donut. Cotton candy candy canes lollipop liquorice
                                                            chocolate marzipan muffin pie liquorice.</p>

                                                        <p> Powder cookie jelly beans sugar plum ice cream. Candy canes I love powder sugar plum tiramisu.
                                                            Liquorice pudding chocolate cake cupcake topping biscuit. Lemon drops apple pie sesame snaps
                                                            tootsie
                                                            roll carrot cake soufflé halvah.
                                                            Biscuit powder jelly beans. Lollipop candy canes croissant icing chocolate cake. Cake fruitcake
                                                            powder pudding pastry.</p>

                                                        <p> Tootsie roll oat cake I love bear claw I love caramels caramels halvah chocolate bar. Cotton
                                                            candy
                                                            gummi bears pudding pie apple pie cookie. Cheesecake jujubes lemon drops danish dessert I love
                                                            caramels powder.</p>

                                                        <p> Chocolate cake icing tiramisu liquorice toffee donut sweet roll cake. Cupcake dessert icing
                                                            dragée
                                                            dessert. Liquorice jujubes cake tart pie donut. Cotton candy candy canes lollipop liquorice
                                                            chocolate marzipan muffin pie liquorice.</p>

                                                        <p> Powder cookie jelly beans sugar plum ice cream. Candy canes I love powder sugar plum tiramisu.
                                                            Liquorice pudding chocolate cake cupcake topping biscuit. Lemon drops apple pie sesame snaps
                                                            tootsie
                                                            roll carrot cake soufflé halvah.
                                                            Biscuit powder jelly beans. Lollipop candy canes croissant icing chocolate cake. Cake fruitcake
                                                            powder pudding pastry.</p>

                                                        <p> Tootsie roll oat cake I love bear claw I love caramels caramels halvah chocolate bar. Cotton
                                                            candy
                                                            gummi bears pudding pie apple pie cookie. Cheesecake jujubes lemon drops danish dessert I love
                                                            caramels powder.</p>

                                                        <p> Chocolate cake icing tiramisu liquorice toffee donut sweet roll cake. Cupcake dessert icing
                                                            dragée
                                                            dessert. Liquorice jujubes cake tart pie donut. Cotton candy candy canes lollipop liquorice
                                                            chocolate marzipan muffin pie liquorice.</p>

                                                        <p>Powder cookie jelly beans sugar plum ice cream. Candy canes I love powder sugar plum tiramisu.
                                                            Liquorice pudding chocolate cake cupcake topping biscuit. Lemon drops apple pie sesame snaps
                                                            tootsie
                                                            roll carrot cake soufflé halvah.</p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Accept</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
										<a href="#" data-toggle="modal" data-target="#exampleModalScrollable2">
	                                        <div class="chip chip-3d gradient-warning mr-1">
	                                            <div class="chip-body">
	                                                <div class="avatar">
	                                                    <div class="avatar-content">
	                                                        CP
	                                                    </div>
	                                                </div>
	                                                <span class="chip-text fontSize">Cash Payment Instruction</span>
	                                            </div>
	                                        </div>
	                                    </a>
	                                    <div class="modal fade" id="exampleModalScrollable2" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-scrollable" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header bg-warning">
                                                        <h5 class="modal-title" id="exampleModalScrollableTitle">Cash Payment Instruction</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p> Biscuit powder jelly beans. Lollipop candy canes croissant icing chocolate cake. Cake fruitcake
                                                            powder pudding pastry.</p>

                                                        <p>Tootsie roll oat cake I love bear claw I love caramels caramels halvah chocolate bar. Cotton
                                                            candy
                                                            gummi bears pudding pie apple pie cookie. Cheesecake jujubes lemon drops danish dessert I love
                                                            caramels powder.</p>

                                                        <p> Chocolate cake icing tiramisu liquorice toffee donut sweet roll cake. Cupcake dessert icing
                                                            dragée
                                                            dessert. Liquorice jujubes cake tart pie donut. Cotton candy candy canes lollipop liquorice
                                                            chocolate marzipan muffin pie liquorice.
                                                        </p>
                                                        <p> Powder cookie jelly beans sugar plum ice cream. Candy canes I love powder sugar plum tiramisu.
                                                            Liquorice pudding chocolate cake cupcake topping biscuit. Lemon drops apple pie sesame snaps
                                                            tootsie
                                                            roll carrot cake soufflé halvah.
                                                            Biscuit powder jelly beans. Lollipop candy canes croissant icing chocolate cake. Cake fruitcake
                                                            powder pudding pastry.</p>

                                                        <p>Tootsie roll oat cake I love bear claw I love caramels caramels halvah chocolate bar. Cotton
                                                            candy
                                                            gummi bears pudding pie apple pie cookie. Cheesecake jujubes lemon drops danish dessert I love
                                                            caramels powder.</p>

                                                        <p> Chocolate cake icing tiramisu liquorice toffee donut sweet roll cake. Cupcake dessert icing
                                                            dragée
                                                            dessert. Liquorice jujubes cake tart pie donut. Cotton candy candy canes lollipop liquorice
                                                            chocolate marzipan muffin pie liquorice.</p>

                                                        <p> Powder cookie jelly beans sugar plum ice cream. Candy canes I love powder sugar plum tiramisu.
                                                            Liquorice pudding chocolate cake cupcake topping biscuit. Lemon drops apple pie sesame snaps
                                                            tootsie
                                                            roll carrot cake soufflé halvah.
                                                            Biscuit powder jelly beans. Lollipop candy canes croissant icing chocolate cake. Cake fruitcake
                                                            powder pudding pastry.</p>

                                                        <p> Tootsie roll oat cake I love bear claw I love caramels caramels halvah chocolate bar. Cotton
                                                            candy
                                                            gummi bears pudding pie apple pie cookie. Cheesecake jujubes lemon drops danish dessert I love
                                                            caramels powder.</p>

                                                        <p> Chocolate cake icing tiramisu liquorice toffee donut sweet roll cake. Cupcake dessert icing
                                                            dragée
                                                            dessert. Liquorice jujubes cake tart pie donut. Cotton candy candy canes lollipop liquorice
                                                            chocolate marzipan muffin pie liquorice.</p>

                                                        <p> Powder cookie jelly beans sugar plum ice cream. Candy canes I love powder sugar plum tiramisu.
                                                            Liquorice pudding chocolate cake cupcake topping biscuit. Lemon drops apple pie sesame snaps
                                                            tootsie
                                                            roll carrot cake soufflé halvah.
                                                            Biscuit powder jelly beans. Lollipop candy canes croissant icing chocolate cake. Cake fruitcake
                                                            powder pudding pastry.</p>

                                                        <p> Tootsie roll oat cake I love bear claw I love caramels caramels halvah chocolate bar. Cotton
                                                            candy
                                                            gummi bears pudding pie apple pie cookie. Cheesecake jujubes lemon drops danish dessert I love
                                                            caramels powder.</p>

                                                        <p> Chocolate cake icing tiramisu liquorice toffee donut sweet roll cake. Cupcake dessert icing
                                                            dragée
                                                            dessert. Liquorice jujubes cake tart pie donut. Cotton candy candy canes lollipop liquorice
                                                            chocolate marzipan muffin pie liquorice.</p>

                                                        <p>Powder cookie jelly beans sugar plum ice cream. Candy canes I love powder sugar plum tiramisu.
                                                            Liquorice pudding chocolate cake cupcake topping biscuit. Lemon drops apple pie sesame snaps
                                                            tootsie
                                                            roll carrot cake soufflé halvah.</p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-warning" data-dismiss="modal">Accept</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
	                                </p> 
									<ul class="nav nav-tabs mb-3 dark-nav-tab" role="tablist">
										<li class="nav-item dark-nav-item">
											<a class="nav-link d-flex align-items-center <?php if(isset($_GET['activeTab']) && $_GET['activeTab']!=""){if($_GET['activeTab']=="information"){echo "active";}}?>" id="information-tab" data-toggle="tab" href="#information" aria-controls="information" role="tab" aria-selected="true">
												<i class="feather icon-user mr-25"></i><span class="d-none d-sm-block">Information</span>
											</a>
										</li>
										<li class="nav-item dark-nav-item">
											<a class="nav-link d-flex align-items-center <?php if(isset($_GET['activeTab']) && $_GET['activeTab']!=""){if($_GET['activeTab']=="hotList"){echo "active";}}?>" id="hotList-tab" data-toggle="tab" href="#hotList" aria-controls="hotList" role="tab" aria-selected="false">
												<i class="feather icon-calendar mr-25"></i><span class="d-none d-sm-block">Hot List</span> 
											</a>
										</li>
										<li class="nav-item dark-nav-item">
											<a class="nav-link d-flex align-items-center <?php if(isset($_GET['activeTab']) && $_GET['activeTab']!=""){if($_GET['activeTab']=="history"){echo "active";}}?>" id="history-tab" data-toggle="tab" href="#history" aria-controls="history" role="tab" aria-selected="false">
												<i class="feather icon-calendar mr-25"></i><span class="d-none d-sm-block">History</span> 
											</a>
										</li> 
										<li class="nav-item dark-nav-item">
											<a class="nav-link d-flex align-items-center <?php if(isset($_GET['activeTab']) && $_GET['activeTab']!=""){if($_GET['activeTab']=="dmChangeHistory"){echo "active";}}?>" id="dmChangeHistory-tab" data-toggle="tab" href="#dmChangeHistory" aria-controls="dmChangeHistory" role="tab" aria-selected="false">
												<i class="feather icon-calendar mr-25"></i><span class="d-none d-sm-block">DM Change History</span>
											</a>
										</li> 
										<li class="nav-item dark-nav-item">
											<a class="nav-link d-flex align-items-center <?php if(isset($_GET['activeTab']) && $_GET['activeTab']!=""){if($_GET['activeTab']=="orgDetailsChangeHistory"){echo "active";}}?>" id="orgDetailsChangeHistory-tab" data-toggle="tab" href="#orgDetailsChangeHistory" aria-controls="orgDetailsChangeHistory" role="tab" aria-selected="false">
												<i class="feather icon-calendar mr-25"></i><span class="d-none d-sm-block">Org Details Change History</span>
											</a>
										</li>
										<li class="nav-item dark-nav-item">
											<a class="nav-link d-flex align-items-center <?php if(isset($_GET['activeTab']) && $_GET['activeTab']!=""){if($_GET['activeTab']=="mobileNoChangeHistory"){echo "active";}}?>" id="mobileNoChangeHistory-tab" data-toggle="tab" href="#mobileNoChangeHistory" aria-controls="mobileNoChangeHistory" role="tab" aria-selected="false">
												<i class="feather icon-phone mr-25"></i><span class="d-none d-sm-block">Mobile No Change History</span>
											</a>
										</li>
										<li class="nav-item dark-nav-item">
											<a class="nav-link d-flex align-items-center <?php if(isset($_GET['activeTab']) && $_GET['activeTab']!=""){if($_GET['activeTab']=="rmHistory"){echo "active";}}?>" id="rmHistory-tab" data-toggle="tab" href="#rmHistory" aria-controls="rmHistory" role="tab" aria-selected="false">
												<i class="feather icon-calendar mr-25"></i><span class="d-none d-sm-block">RM History</span>
											</a>
										</li>
										<li class="nav-item dark-nav-item"> 
											<a class="nav-link d-flex align-items-center <?php if(isset($_GET['activeTab']) && $_GET['activeTab']!=""){if($_GET['activeTab']=="rmChangeHistory"){echo "active";}}?>" id="rmChangeHistory-tab" data-toggle="tab" href="#rmChangeHistory" aria-controls="rmChangeHistory" role="tab" aria-selected="false">
												<i class="feather icon-calendar mr-25"></i><span class="d-none d-sm-block">RM Change History</span>
											</a>
										</li>
										<li class="nav-item dark-nav-item">
											<a class="nav-link d-flex align-items-center <?php if(isset($_GET['activeTab']) && $_GET['activeTab']!=""){if($_GET['activeTab']=="order"){echo "active";}}?>" id="order-tab" data-toggle="tab" href="#order" aria-controls="order" role="tab" aria-selected="false">
												<i class="feather icon-info mr-25"></i><span class="d-none d-sm-block">Pending Order</span>
											</a>
										</li>
										<li class="nav-item dark-nav-item">
											<a class="nav-link d-flex align-items-center <?php if(isset($_GET['activeTab']) && $_GET['activeTab']!=""){if($_GET['activeTab']=="allOrder"){echo "active";}}?>" id="allOrder-tab" data-toggle="tab" href="#allOrder" aria-controls="allOrder" role="tab" aria-selected="false">
												<i class="feather icon-check-square mr-25"></i><span class="d-none d-sm-block">All Order</span> 
											</a>
										</li>
										<li class="nav-item dark-nav-item"> 
											<a class="nav-link d-flex align-items-center <?php if(isset($_GET['activeTab']) && $_GET['activeTab']!=""){if($_GET['activeTab']=="details"){echo "active";}}?>" id="details-tab" data-toggle="tab" href="#details" aria-controls="details" role="tab" aria-selected="false">
												<i class="feather icon-info mr-25"></i><span class="d-none d-sm-block">Services</span>
											</a>
										</li>
										<li class="nav-item dark-nav-item">
											<a class="nav-link d-flex align-items-center <?php if(isset($_GET['activeTab']) && $_GET['activeTab']!=""){if($_GET['activeTab']=="process"){echo "active";}}?>" id="process-tab" data-toggle="tab" href="#process" aria-controls="process" role="tab" aria-selected="false">
												<i class="feather icon-share-2 mr-25"></i><span class="d-none d-sm-block">Service Process</span>
											</a>
										</li>
										<li class="nav-item dark-nav-item">
											<a class="nav-link d-flex align-items-center <?php if(isset($_GET['activeTab']) && $_GET['activeTab']!=""){if($_GET['activeTab']=="service"){echo "active";}}?>" id="service-tab" data-toggle="tab" href="#service" aria-controls="service" role="tab" aria-selected="false">
												<i class="feather icon-check-square mr-25"></i><span class="d-none d-sm-block">All Service</span>
											</a>  
										</li>
										<li class="nav-item dark-nav-item">
											<a class="nav-link d-flex align-items-center <?php if(isset($_GET['activeTab']) && $_GET['activeTab']!=""){if($_GET['activeTab']=="cashReceived"){echo "active";}}?>" id="cashReceived-tab" data-toggle="tab" href="#cashReceived" aria-controls="cashReceived" role="tab" aria-selected="false">
												<i class="feather icon-disc mr-25"></i><span class="d-none d-sm-block">Cash Received</span>
											</a> 
										</li>
									</ul>
									<div class="tab-content">
										<?php include 'manageOrganizationInformation.php'; ?> 
										<?php include 'manageOrganizationHotList.php'; ?>
										<?php include 'manageOrganizationHistory.php'; ?>
										<?php include 'manageOrganizationDmChangeHistory.php'; ?> 
										<?php include 'manageOrganizationDetailsChangeHistory.php'; ?>  
										<?php include 'mobileNoChangeHistory.php'; ?> 
										<?php include 'manageOrganizationRmHistory.php'; ?>
										<?php include 'manageOrganizationRmChangeHistory.php'; ?> 
										<?php include 'manageOrganizationPendingOrder.php'; ?> 
										<?php include 'manageOrganizationAllOrder.php'; ?> 
										<?php include 'manageOrganizationDetails.php'; ?> 
										<?php include 'manageOrganizationProcess.php'; ?>
										<?php include 'manageOrganizationService.php'; ?> 
										<?php include 'manageOrganizationCashReceived.php'; ?> 
									</div>
								</div>
							</div>   
							<div class="modal fade" id="modalUploadImage" role="dialog" aria-hidden="false"> 
								<div class="modal-dialog modal-lg" role="document">
									<div class="modal-content">
										<div class="modal-header">
											<h5 id="service_title" class="modal-title">Upload File</h5>
											<button type="button" class="close" data-dismiss="modal" aria-label="Close">
												<span aria-hidden="true">&times;</span>
											</button>
										</div>
										<form action="backendFilesFolders/uploadDocumentForService" method="POST" enctype="multipart/form-data">
											<input type="hidden" value="<?php echo $_GET['value'];?>" name="value">
											<input type="hidden" id="serviceSubscribe" name="serviceSubscribe">
											<div class="modal-body">
												<div class="row after-add-more">
													<div class="col-md-3 mb-1">
														<input type="file" name="uploadDocument[]" class="form-control">
													</div>
													<div class="col-4">
														<input type="text" name="remarks[]" class="form-control" placeholder="File Name">
													</div>
													<div class="col-2">
														<select name="forServiceDocument[]" class="form-control">
															<option value="For Customer">For Customer</option>
															<option value="For Employee">For Employee</option>
														</select>
													</div>
													<div class="col-3 change">
													   <a class="btn btn-success add-more">+ Add More</a>
													</div>
												</div>
												<div class="row">
													<div class="col-4">
														<label>Renew Service</label>
														<select name="renewService" class="form-control">
															<option value="Yes">Yes</option>
															<option value="No">No</option>
														</select>
													</div>
													<div class="col-md-4 mb-1">
														<label>Service Due Date</label>
														<input type="date" class="form-control" id="serviceDueDate" placeholder="Service Due Date">
													</div>
												</div>
											</div>
											<div class="modal-footer">
												<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
												<button type="submit" class="btn btn-primary"><i class="feather icon-check"> </i>Close Service</button>
											</div>
										</form>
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
		<footer class="footer footer-static footer-light">
			<p class="clearfix blue-grey lighten-2 mb-0"><span class="float-md-left d-block d-md-inline-block mt-25">COPYRIGHT &copy; 2019<a class="text-bold-800 grey darken-2" href="https://1.envato.market/pixinvent_portfolio" target="_blank">Pixinvent,</a>All rights Reserved</span><span class="float-md-right d-none d-md-block">Hand-crafted & Made with<i class="feather icon-heart pink"></i></span>
				<button class="btn btn-primary btn-icon scroll-top" type="button"><i class="feather icon-arrow-up"></i></button>
			</p>
		</footer>
		<script src="app-assets/vendors/js/vendors.min.js"></script>
		<script src="app-assets/vendors/js/forms/select/select2.full.min.js"></script>
		<script src="app-assets/vendors/js/forms/validation/jqBootstrapValidation.js"></script>
		<script src="app-assets/vendors/js/pickers/pickadate/picker.js"></script>
		<script src="app-assets/vendors/js/pickers/pickadate/picker.date.js"></script>
		<script src="app-assets/js/core/app-menu.js"></script>
		<script src="app-assets/js/core/app.js"></script>
		<script src="app-assets/js/scripts/components.js"></script>
		<script src="app-assets/js/scripts/pages/app-user.js"></script>
		<script src="app-assets/js/scripts/navs/navs.js"></script> 
		<script>
			$('.add-more').click(function(){
				var html = $(".after-add-more").first().clone();
				$(html).find(".change").html("<a class='btn btn-danger remove'>- Remove</a>");
				$(".after-add-more").last().after(html);
			});
         
			$("body").on("click",".remove",function(){ 
				$(this).parents(".after-add-more").remove();
			});

			$('.add-more-din').click(function(){
				var html = $(".after-add-more-din").first().clone();
				$(html).find(".change-din").html("<a class='btn btn-danger remove'>- Remove</a>"); 
				$(".after-add-more-din").last().after(html);
			}); 
         
			$("body").on("click",".remove",function(){ 
				$(this).parents(".after-add-more-din").remove();
			});

			function assignModal()
			{
				$('#service_assign_modal').modal('show'); 
			}
			function addOrganizationDin()
			{
				$('#din_manage_modal').modal('show');
			} 
			/*function createNewDIN() 
			{
				document.getElementById("uploadDinNumber").submit();
			}*/
			function createNewDIN() 
			{
				organizationId = document.getElementById("organizationId").value; 
				directorName = document.getElementById("directorName").value;
				dinNumber = document.getElementById("dinNumber").value;
				
				var datastring = "organizationId="+organizationId+"&directorName="+directorName+"&dinNumber="+dinNumber				
				$.ajax({
					type: "POST",
					url: 'backendFilesFolders/uploadDinNumberBackend', 
					data: datastring,
					success: function(result)
					{
						//alert(result);
						str1=result;
						str1=str1.trim();
						
						if(!(str1.localeCompare("1")))
						{
							alert("DIN Number Added Successfully !!!");
							location.reload();
						}
						else
						{
							alert("Database error "+result+" !!!");
							return;
						}
					}
				});
			}
			function updateNewDIN(x) 
			{
				var hotListId = $('#hotListId'+x).val();
				var directorName = $('#directorName'+x).val();
				var dinNumber = $('#dinNumber'+x).val();

				if(hotListId=="")
				{
					alert("Select Id Before Submit...");
					return;
				}
				else if(directorName=="")
				{
					alert("Provide Director Name Before Submit..."); 
					return;
				}
				else if(dinNumber=="")
				{
					alert("Provide DIN Number Before Submit..."); 
					return;
				}
				else 
				{
					var datastring = "directorName="+directorName+"&hotListId="+hotListId+"&dinNumber="+dinNumber+"&roleId=updateDIN";
					$.ajax({
						type: "POST",
						url: 'backendFilesFolders/updateDINNumber',
						data: datastring,
						success: function(result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("DIN Number Updated Successfully !!!");
								var locationUrl = <?php echo '"'.$_GET['value'].'"';?>;
								location.href="manageOrganization?activeTab=information&value="+locationUrl;
							}
							else if(!(str1.localeCompare("2")))
							{
								alert("Error In DIN Number Table !!!");
								return;
							}
							else
							{
								alert("Database error "+result+" !!!"); 
								return;
							}
						}
					});
				}
			}
			function documentUpload(order_id)
			{
				$('#serviceSubscribe').val(order_id);
				$('#modalUploadImage').modal('show');
			}
			function updateOrganization(x)
			{
				location.href="updateOrganization?value="+x;
			}
			function withdrawService(x) 
			{
				counterServiceSubscribeId = $('#counterServiceSubscribeId'+x).val();
				if(counterServiceSubscribeId!="")
				{
					var datastring = "counterServiceSubscribeId="+counterServiceSubscribeId+"&role=withdrawService";
					$.ajax({
						type: "POST",
						url: 'backendFilesFolders/withdrawServiceBackend',
						data: datastring,
						success: function(result)
						{
							alert(result);
							var locationUrl = <?php echo '"'.$_GET['value'].'"';?>;
							location.href="manageOrganization?activeTab=details&value="+locationUrl;
						}
					});
				}
			}
			function reassignService(x)
			{
				counterServiceSubscribeId = $('#counterServiceSubscribeId'+x).val();
				if(counterServiceSubscribeId!="")
				{
					var datastring = "counterServiceSubscribeId="+counterServiceSubscribeId+"&role=reassignService";
					$.ajax({
						type: "POST",
						url: 'backendFilesFolders/withdrawServiceBackend',
						data: datastring,
						success: function(result)
						{
							alert(result);
							var locationUrl = <?php echo '"'.$_GET['value'].'"';?>;
							location.href="manageOrganization?activeTab=details&value="+locationUrl;
						}
					});
				}
			}
			function getsubService()
			{
				var org = $('#org_id').val();
				service_id = $('#service_id').val();
				if(service_id!="")
				{
					var datastring = "service_id="+service_id+"&org="+org;
					$.ajax({
						type: "POST",
						url: 'backendFilesFolders/getSubService',
						data: datastring,
						success: function(result)
						{
							document.getElementById("sub_service").innerHTML = result;
						}
					});
				}
			} 
        	function closeHotLinkDetails(x)
			{
				document.getElementById("submitHotLinkDetailsButton"+x).style.display = "none";
				document.getElementById("loadingSubmitHotLinkDetailsButton"+x).style.display = "block";

				hotLinkId=document.getElementById("hotLinkId"+x).value;				
				instructionDetails=document.getElementById("closeRemarksDetails"+x).value;
				instructionDetails = instructionDetails.replaceAll("&","~");

			    if(instructionDetails=="")
				{
					alert("Please Provide Instruction Befor Submit");
					document.getElementById("submitHotLinkDetailsButton").style.display = "block";
					document.getElementById("loadingSubmitHotLinkDetailsButton").style.display = "none";
					return;
				}
			    else
			    {
			    	var datastring="hotLinkId="+hotLinkId+"&instructionDetails="+instructionDetails;
					$.ajax({
						url: "backendFilesFolders/indexHotListCloseBackend",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							alert(result); 
							location.reload();
						}
					});
			    }
			}
			function assignService()
			{
				var org = $('#org_id').val();
				var customer = $('#customer_id').val();
				var service_id = $('#service_id').val();
				var service_charge = $('#service_charge').val();
				var sub_service = $('#sub_service').val();
				var service_charge_cycle = $('#service_cycle').val();
				var remarks = $('#remarks').val();

				if(org=="")
				{
					alert("Select Organization Before Submit...");
					return;
				}
				else if(customer=="")
				{
					alert("Select Customer Before Submit...");
					return;
				}
				else if(service_id=="")
				{
					alert("Select Service Group Before Submit...");
					return;
				}
				else if(service_charge=="")
				{
					alert("Select Service Charge Before Submit..."); 
					return;
				}
				else if(sub_service=="")
				{
					alert("Select Service Before Submit...");
					return;
				}
				else if(service_charge_cycle=="")
				{
					alert("Select Service Cycle Before Submit...");
					return;
				}
				else
				{
					var datastring = "service_id=" + service_id + "&customer_id=" + customer + "&org_id=" + org + "&service_charge=" + service_charge + "&sub_service=" + sub_service + "&service_charge_cycle=" + service_charge_cycle+ "&remarks=" + remarks;
					$.ajax({
						type: "POST",
						url: 'backendFilesFolders/assignNewService',  
						data: datastring,
						success: function(result)
						{
							// alert(result);
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("New Service Created Successfully !!!");
								var locationUrl = <?php echo '"'.$_GET['value'].'"';?>;
								location.href="manageOrganization?activeTab=information&value="+locationUrl; 
							}
							else if(!(str1.localeCompare("2")))
							{
								alert("Error In Service Table !!!");
								return;
							}
							else if(!(str1.localeCompare("3")))
							{
								alert("Service Already Exist In Database. ");
								return;
							}
							else
							{
								alert("Database error "+result+" !!!");
								return;
							}
						}
					});
				}
			}
			function assignOrderModal()
			{
				$('#order_assign_modal').modal('show');
			}
			function createNewOrder()
			{
				var org = $('#org_id').val();
				var customer = $('#customer_id').val();
				var selectProduct = $('#selectProduct').val();
				var selectAssignTo = $('#selectAssignTo').val();
				var professionalFees = $('#professionalFees').val();
				var governmentFees = $('#governmentFees').val();
				var othersFees = $('#othersFees').val();

				if(org=="")
				{
					alert("Select Organization Before Submit...");
					return;
				}
				else if(customer=="")
				{
					alert("Select Customer Before Submit...");  
					return;
				}
				else if(selectProduct=="")
				{
					alert("Select product Before Submit...");
					return;
				}
				else if(selectAssignTo=="")
				{
					alert("Select Assign TO Before Submit...");
					return;
				}
				else if(professionalFees=="")
				{
					alert("Select Professional Fees Before Submit..."); 
					return;
				}
				else if(governmentFees=="")
				{
					alert("Select Government Fees Before Submit...");
					return;
				}
				else if(othersFees=="")
				{
					alert("Select Other Fees Before Submit...");
					return; 
				}
				else 
				{
					var datastring = "customer_id="+customer+"&org_id="+org+"&selectProduct="+selectProduct+"&selectAssignTo="+selectAssignTo+"&professionalFees="+professionalFees+"&governmentFees="+governmentFees+"&othersFees="+othersFees;
					$.ajax({
						type: "POST",
						url: 'backendFilesFolders/createNewOrder',
						data: datastring,
						success: function(result)
						{
							//alert(result);
							str1=result;
							str1=str1.trim();

							// document.getElementById("test").value = result;

							if(!(str1.localeCompare("1")))
							{
								alert("New Order Created Successfully !!!");
								var locationUrl = <?php echo '"'.$_GET['value'].'"';?>;
								location.href="manageOrganization?activeTab=order&value="+locationUrl;
							}
							else if(!(str1.localeCompare("2")))
							{
								alert("Error In Order Table !!!");
								return;
							}
							else
							{
								alert("Database error "+result+" !!!");
								return;
							}
						}
					});
				}
			}
			function updateServiceDetails(x)
			{
				counter = $('#counterServiceSubscribeId'+x).val();
				serviceCharge = $('#serviceCharge'+x).val();
				serviceCycle = $('#serviceCycle'+x).val();
				serviceRemarks = $('#serviceRemarks'+x).val();
				
				if(serviceCharge=="" && serviceCharge<1)
				{
					alert("Service charge can't be left blank.");
					return;
				}
				else if(serviceCycle=="")
				{
					alert("Service cycle can't left blank.");
					return;
				}
				else
				{
					var datastring="serviceCharge="+serviceCharge+"&serviceCycle="+serviceCycle+"&serviceRemarks="+serviceRemarks+"&counter="+counter;
					// alert (datastring);
					$.ajax({
						type: "POST",
						url: 'backendFilesFolders/updateServiceDetails',
						catch:false,
						data:datastring,
						success: function(result)
						{
							str1=result;
							str1=str1.trim();
							// alert(result);
							if(!(str1.localeCompare("1")))
							{
								alert("Service Updated Successfully !!!");
								var locationUrl = <?php echo '"'.$_GET['value'].'"';?>;
								location.href="manageOrganization?activeTab=details&value="+locationUrl;
							}
							else
							{
								alert("Database error "+result+" !!!");
								return;
							}
						}
					});
				}
			}
			function deleteServiceLog(x)
			{
				if(confirm("Are You Sure You Want To Delete This Service Log?"))
				{
					var datastring="counter="+x;
					$.ajax({
						type: "POST",
						url: 'backendFilesFolders/deleteServiceLogDetails',
						catch:false,
						data:datastring,
						success: function(result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Deleted Successfully !!!");
								var locationUrl = <?php echo '"'.$_GET['value'].'"';?>;
								location.href="manageOrganization?activeTab=process&value="+locationUrl;
							}
							else
							{
								alert("Database error "+result+" !!!");
								return;
							}
						}
					});
				}
			}
			function deleteAssignee(x)
			{
				if(confirm("Are You Sure You Want To Delete This Service?")) 
				{
					counter = $('#counterServiceSubscribeId'+x).val();
					var datastring="counter="+counter; 
					$.ajax({
						type: "POST",
						url: 'backendFilesFolders/deleteServiceDetails',
						catch:false,
						data:datastring,
						success: function(result)
						{
							//alert(result);
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Deleted Successfully !!!");
								var locationUrl = <?php echo '"'.$_GET['value'].'"';?>;
								location.href="manageOrganization?activeTab=details&value="+locationUrl;
							}
							else if(!(str1.localeCompare("2")))
							{
								alert("Error in Org.Ledger Statement Table !!!");
								return;
							}
							else
							{
								alert("Database error "+result+" !!!");
								return;
							}
						}
					});
				}
			}
			function updateAssignee(x)
			{
				if(confirm("Are You Sure You Want To Update This Asignee?"))
				{
					updateAssignee = $('#updateAssignee'+x).val();
					serviceCharge = $('#serviceCharge'+x).val();
					counter = $('#counter'+x).val();
					var datastring="updateAssignee="+updateAssignee+"&serviceCharge="+serviceCharge+"&counter="+counter;
					$.ajax({
						type: "POST",
						url: 'backendFilesFolders/updateAssignee',
						catch:false,
						data:datastring,
						success: function(result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Asignee Update Successfully !!!");
								var locationUrl = <?php echo '"'.$_GET['value'].'"';?>;
								location.href="manageOrganization?activeTab=details&value="+locationUrl;
							}
							else
							{
								alert("Database error "+result+" !!!");
								return;
							}
						}
					});
				}
			}
			function updateServiceLog(x) 
			{
				if(confirm("Are You Sure You Want To Update Log?"))
				{
					rowValue = $('#rowValue'+x).val();
					fileStatus = $('#fileStatus'+x).val();
					auditType = $('#auditType'+x).val();
					customerValue = $('#customerValue'+x).val();
					forPeriod = $('#forPeriod'+x).val();
					filingDate = $('#filingDate'+x).val();
					serviceDueDate = $('#serviceDueDate'+x).val();
					
					var datastring="fileStatus="+fileStatus+"&auditType="+auditType+"&customerValue="+customerValue+"&forPeriod="+forPeriod+"&filingDate="+filingDate+"&serviceDueDate="+serviceDueDate+"&rowValue="+rowValue;
					$.ajax({
						type: "POST",
						url: 'backendFilesFolders/updateServiceLog',
						catch:false,
						data:datastring,
						success: function(result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Log Updated Successfully !!!");
								var locationUrl = <?php echo '"'.$_GET['value'].'"';?>;
								location.href="manageOrganization?activeTab=process&value="+locationUrl;
							}
							else
							{
								alert("Database error "+result+" !!!");
								return;
							}
						}
					});
				}
			}
			function makePaymentModal(x)
			{
				document.getElementById("counterVal").value = document.getElementById("value"+x).value;
				$('#myModal').modal('show'); 
			} 
			function makePayment()
			{
				valuesPost = document.getElementById("counterVal").value;
				payThrough = document.getElementById("payThrough").value;
				receivedThrough = document.getElementById("receivedThrough").value;
				amountForfeit = document.getElementById("amountForfeit").value;
				amountForfeitPerticuler = document.getElementById("amountForfeitPerticuler").value;
				
				document.getElementById("renewServiceButton").style.display = "none";
				document.getElementById("loadingRenewServiceButton").style.display = "block";
				
				if(valuesPost=="")
				{
					alert("Error ! Please Check Befor Submit.");
					document.getElementById("renewServiceButton").style.display = "block";
					document.getElementById("loadingRenewServiceButton").style.display = "none";
					return;
				}
				else if(payThrough=="")
				{
					alert("Please Select Pay Through Befor Submit.");
					document.getElementById("renewServiceButton").style.display = "block";
					document.getElementById("loadingRenewServiceButton").style.display = "none"; 
					return;
				}
				else if(receivedThrough=="")
				{
					alert("Please Select Received Through Befor Submit.");
					document.getElementById("renewServiceButton").style.display = "block";
					document.getElementById("loadingRenewServiceButton").style.display = "none";
					return;
				}
				else if(amountForfeit>0)
				{
					if(amountForfeitPerticuler=="")
					{
						alert("Please Provide Forfeit Perticuler Befor Submit.");
						document.getElementById("renewServiceButton").style.display = "block";
						document.getElementById("loadingRenewServiceButton").style.display = "none";
						return;
					}
					else
					{
						document.getElementById("makePaymentForm").submit();
					}
				}
				else
				{
					document.getElementById("makePaymentForm").submit();
				}
			}
			$(document).ready(function() {
				// This moves the modal to the body element, which fixes the issue where the modal backdrop covers the modal.
				$('.modal').on('show.bs.modal', function () {
					$(this).appendTo('body');
				});
			});
		</script>
	</body>
</html>  
<?php
		}
		else
		{
			echo "<script>alert('You Dont Have Permission To Access This Page.');location.href='index';</script>";
		}
	}
?>