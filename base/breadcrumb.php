<?php
$conn = $GLOBALS['conn'] ?? ($conn ?? null);
$rowUserProfilePic = [];
if ($conn instanceof mysqli) {
	$selectUserProfilePic = mysqli_query($conn, "SELECT * FROM user_table WHERE user_id='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "'");
	$rowUserProfilePic = $selectUserProfilePic ? (mysqli_fetch_array($selectUserProfilePic) ?: []) : [];
}

$imageSrc = "app-assets/images/portrait/small/avatar-s-11.jpg"; // Default image
if (!empty($rowUserProfilePic['image_file'])) {
	$imageSrc = "userImage/" . $rowUserProfilePic['image_file'];
}
?>
<div class="row">
	<div class="col-12">
		<div class="card"
			style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; box-shadow: 0 4px 15px 0 rgba(118, 75, 162, 0.4);">
			<div class="card-body" style="padding: 20px;">
				<div class="row align-items-center">
					<div class="col-md-4 col-12 d-flex justify-content-start align-items-center mb-md-0 mb-2">
						<div class="avatar mr-1">
							<img src="<?php echo $imageSrc; ?>" alt="avtar img holder" height="90" width="90"
								style="border-radius: 50%; border: 2px solid rgba(255,255,255,0.5);">
						</div>
						<div>
							<h4 class="mb-0 text-white"
								style="font-weight: 600; text-shadow: 0 2px 4px rgba(0,0,0,0.2);">
								<?php echo $_SESSION['userDataLenstaxCrm']['user_full_name']; ?>
							</h4>
							<p class="card-text text-white" style="margin-bottom: 0; font-size: 0.85rem; opacity: 0.9;">
								Employee ID : <?php echo $_SESSION['userDataLenstaxCrm']['user_id']; ?><br>
								Contact No. : <?php echo $rowUserProfilePic['mobile']; ?>
							</p>
						</div>
					</div>
					<div class="col-md-8 col-12">
						<div
							style="background: rgba(255, 255, 255, 0.15); border-radius: 10px; padding: 15px; border: 1px solid rgba(255, 255, 255, 0.2);">
							<h5 class="text-white mb-1" style="font-weight: bold;">About</h5>
							<p class="text-white mb-0" style="font-size: 0.9rem; opacity: 0.95;">
								<?php echo !empty($rowUserProfilePic['description_user']) ? $rowUserProfilePic['description_user'] : 'No description available.'; ?>
							</p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<style>
	@media (max-width: 768px) {
		.content-header .breadcrumbs-top .breadcrumb {
			display: flex;
			flex-direction: column;
			align-items: stretch;
			padding-left: 0;
			margin-bottom: 0.75rem;
		}

		.content-header .breadcrumbs-top .breadcrumb-item {
			width: 100%;
		}

		.content-header .breadcrumbs-top .breadcrumb-item+.breadcrumb-item::before {
			display: none;
		}

		.content-header .breadcrumbs-top .breadcrumb-item a,
		.content-header .breadcrumbs-top .breadcrumb-item.active {
			display: block;
			width: 100%;
			white-space: normal;
		}

		.content-header-title {
			display: block;
			width: 100%;
			margin-bottom: 0.75rem;
		}
	}
</style>
<div class="content-header row">
	<div class="content-header-left col-md-9 col-12 mb-2">
		<div class="row breadcrumbs-top">
			<div class="col-12">
				<h2 class="content-header-title float-left mb-0"><?php echo $mainPageName; ?></h2>
				<?php
				if ($subPageName != "") {
					?>
					<div class="breadcrumb-wrapper col-12">
						<ol class="breadcrumb">
							<li class="breadcrumb-item"><a href="index">Home</a></li>
							<li class="breadcrumb-item active"><?php echo $subPageName; ?></li>
						</ol>
					</div>
					<?php
				}
				?>
			</div>
		</div>
	</div>
	<div class="content-header-right text-md-right col-md-3 col-12 d-md-block d-none">
		<div class="form-group breadcrum-right d-flex justify-content-end align-items-center">
			<div class="dropdown">
				<button class="btn-icon btn btn-primary btn-round btn-sm dropdown-toggle" type="button"
					data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i
						class="feather icon-settings"></i></button>
				<div class="dropdown-menu dropdown-menu-right"><a class="dropdown-item" href="#">Chat</a><a
						class="dropdown-item" href="#">Email</a><a class="dropdown-item" href="#">Calendar</a></div>
			</div>
			<!-- <img src="<?php echo $imageSrc; ?>" alt="user-avatar" height="60" width="60"
				style="margin-left: 1rem; border-radius: 50%;"> -->
		</div>
	</div>
</div>