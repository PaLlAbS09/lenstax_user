<?php
ob_start();
session_start();
include 'base/databaseConnection.php';

if (!isset($_SESSION['userDataLenstaxCrm']['user_id']) || empty($_SESSION['userDataLenstaxCrm']['user_id'])) {
    echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=logout'>";
    exit;
}

$mainPageName = "Branch Management";
$subPageName = "Branch Management";

// Auto-ensure geofence columns in master_branch_details exist safely
@mysqli_query($conn, "ALTER TABLE branch_details ADD COLUMN IF NOT EXISTS branch_latitude VARCHAR(50) DEFAULT NULL");
@mysqli_query($conn, "ALTER TABLE branch_details ADD COLUMN IF NOT EXISTS branch_longitude VARCHAR(50) DEFAULT NULL");
@mysqli_query($conn, "ALTER TABLE branch_details ADD COLUMN IF NOT EXISTS geofence_radius_meters INT DEFAULT 100");

// Check if new columns exist in database table
$hasGeoColumns = false;
$colCheck = mysqli_query($conn, "SHOW COLUMNS FROM branch_details LIKE 'branch_latitude'");
if ($colCheck && mysqli_num_rows($colCheck) > 0) {
    $hasGeoColumns = true;
}

// Fetch branches
$branchesQuery = mysqli_query($conn, "SELECT * FROM branch_details ORDER BY branch_id ASC");
$branches = [];
$totalBranches = 0;
$activeBranches = 0;
$geofencedBranches = 0;

if ($branchesQuery) {
    while ($row = mysqli_fetch_assoc($branchesQuery)) {
        $branches[] = $row;
        $totalBranches++;
        if (!empty($row['status']) && $row['status'] == 1) {
            $activeBranches++;
        }
        if (!empty($row['branch_latitude']) && !empty($row['branch_longitude'])) {
            $geofencedBranches++;
        }
    }
}
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta name="author" content="Lenstax">
    <title><?php echo $subPageName; ?> | <?php echo $rowOrganizationDetails['organization_name'] ?? 'PurifyLooks'; ?></title>
    <link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">
    <link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600,700" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
    <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/tables/datatable/datatables.min.css">
    <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/extensions/sweetalert2.min.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap-extended.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/colors.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/components.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/themes/dark-layout.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/themes/semi-dark-layout.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/core/menu/menu-types/vertical-menu.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/core/colors/palette-gradient.css">
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />

    <style>
        :root {
            --primary-accent: #7367f0;
            --primary-gradient: linear-gradient(135deg, #7367f0 0%, #9e95f5 100%);
            --card-radius: 16px;
        }

        .stat-card {
            border-radius: var(--card-radius) !important;
            border: none !important;
            box-shadow: 0 4px 20px 0 rgba(0, 0, 0, 0.06) !important;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            overflow: hidden;
        }
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px 0 rgba(115, 103, 240, 0.15) !important;
        }
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .main-card {
            border-radius: var(--card-radius) !important;
            border: none !important;
            box-shadow: 0 4px 25px 0 rgba(0, 0, 0, 0.05) !important;
        }
        .main-card .card-header {
            background-color: #ffffff;
            border-bottom: 1px solid #f1f1f4;
            padding: 1.3rem 1.6rem !important;
        }

        /* Map styling */
        .map-container {
            height: 350px;
            width: 100%;
            border-radius: 12px;
            overflow: hidden;
            border: 2px solid #e7eaf3;
            box-shadow: inset 0 2px 6px rgba(0,0,0,0.08);
            position: relative;
            z-index: 1;
        }
        .preview-map-container {
            height: 380px;
            width: 100%;
            border-radius: 12px;
            overflow: hidden;
            border: 2px solid #e7eaf3;
        }

        .map-search-box {
            position: relative;
            z-index: 2;
        }
        .map-search-dropdown {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            max-height: 200px;
            overflow-y: auto;
            background: #fff;
            border: 1px solid #dfe3e7;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.12);
            z-index: 1050;
            display: none;
        }
        .map-search-item {
            padding: 9px 14px;
            cursor: pointer;
            border-bottom: 1px solid #f4f5f7;
            font-size: 0.88rem;
            color: #4b4b4b;
            transition: background-color 0.15s;
        }
        .map-search-item:hover {
            background-color: #f2f0ff;
            color: #7367f0;
        }
        .map-search-item:last-child {
            border-bottom: none;
        }

        .coord-pill {
            display: inline-flex;
            align-items: center;
            background: #f8f9fc;
            border: 1px solid #e0e5ee;
            border-radius: 30px;
            padding: 4px 12px;
            font-size: 0.82rem;
            font-family: monospace;
            color: #4b5563;
        }

        .preset-badge {
            cursor: pointer;
            padding: 5px 11px;
            border-radius: 20px;
            border: 1px solid #dfe3e7;
            background: #f8f9fa;
            font-size: 0.78rem;
            font-weight: 600;
            color: #5e5873;
            transition: all 0.2s ease;
        }
        .preset-badge:hover, .preset-badge.active {
            background: #7367f0;
            color: #ffffff;
            border-color: #7367f0;
        }

        .table thead th {
            background-color: #f8f8f8;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #eaedf1;
        }

        .branch-badge {
            font-size: 0.78rem;
            padding: 5px 10px;
            border-radius: 6px;
            font-weight: 500;
        }

        /* SQL Banner */
        .sql-alert-box {
            background: linear-gradient(135deg, #fff8e1 0%, #fff3cd 100%);
            border-left: 5px solid #ffc107;
            border-radius: 12px;
            padding: 16px 20px;
            margin-bottom: 24px;
        }
    </style>
</head>

<body class="vertical-layout vertical-menu-modern 2-columns navbar-floating footer-static" data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
    <?php include 'base/header.php'; ?>
    <?php include 'base/menubar.php'; ?>

    <div class="app-content content">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper">
            <?php include 'base/breadcrumb.php'; ?>

            <div class="content-body">
                <!-- If new columns are missing, show informational banner with copyable SQL -->
                <?php if (!$hasGeoColumns) { ?>
                <div class="sql-alert-box shadow-sm">
                    <div class="d-flex justify-content-between align-items-start flex-wrap">
                        <div>
                            <h5 class="text-warning font-weight-bold mb-1">
                                <i class="fa-solid fa-triangle-exclamation mr-1"></i> Database Table Update Required
                            </h5>
                            <p class="mb-2 text-muted" style="font-size: 0.9rem;">
                                The table <code>master_branch_details</code> needs the new columns (<code>branch_latitude</code>, <code>branch_longitude</code>, <code>geofence_radius_meters</code>, etc.) for geofence attendance.
                            </p>
                        </div>
                        <button class="btn btn-sm btn-outline-warning font-weight-bold" type="button" data-toggle="collapse" data-target="#sqlCollapse" aria-expanded="false">
                            <i class="fa-solid fa-code mr-1"></i> View SQL Script
                        </button>
                    </div>
                    <div class="collapse mt-2" id="sqlCollapse">
                        <div class="card card-body bg-white border p-2 mb-0">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="font-weight-bold text-dark" style="font-size: 0.82rem;">Run this query in phpMyAdmin or MySQL:</span>
                                <button class="btn btn-xs btn-primary" onclick="copySqlToClipboard();">
                                    <i class="fa-regular fa-copy mr-1"></i> Copy SQL
                                </button>
                            </div>
                            <pre id="sqlCodeBlock" class="p-2 mb-0 bg-light text-dark font-weight-bold" style="font-size: 0.8rem; border-radius: 6px; overflow-x: auto;">ALTER TABLE `master_branch_details`
  ADD COLUMN `branch_latitude` DECIMAL(10, 8) NULL AFTER `branch_address`,
  ADD COLUMN `branch_longitude` DECIMAL(11, 8) NULL AFTER `branch_latitude`,
  ADD COLUMN `geofence_radius_meters` INT(11) NOT NULL DEFAULT 100 AFTER `branch_longitude`,
  ADD COLUMN `created_at` DATETIME NULL DEFAULT CURRENT_TIMESTAMP AFTER `geofence_radius_meters`,
  ADD COLUMN `updated_at` DATETIME NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER `created_at`;</pre>
                        </div>
                    </div>
                </div>
                <?php } ?>

                <!-- Stats Overview Row -->
                <div class="row">
                    <div class="col-xl-3 col-md-6 col-12">
                        <div class="card stat-card">
                            <div class="card-body d-flex align-items-center justify-content-between p-2">
                                <div>
                                    <h3 class="font-weight-bolder mb-0 text-primary"><?php echo $totalBranches; ?></h3>
                                    <p class="card-text text-muted mb-0 font-weight-bold" style="font-size: 0.85rem;">Total Branches</p>
                                </div>
                                <div class="stat-icon bg-light-primary text-primary">
                                    <i class="fa-solid fa-building"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 col-12">
                        <div class="card stat-card">
                            <div class="card-body d-flex align-items-center justify-content-between p-2">
                                <div>
                                    <h3 class="font-weight-bolder mb-0 text-success"><?php echo $activeBranches; ?></h3>
                                    <p class="card-text text-muted mb-0 font-weight-bold" style="font-size: 0.85rem;">Active Branches</p>
                                </div>
                                <div class="stat-icon bg-light-success text-success">
                                    <i class="fa-solid fa-circle-check"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 col-12">
                        <div class="card stat-card">
                            <div class="card-body d-flex align-items-center justify-content-between p-2">
                                <div>
                                    <h3 class="font-weight-bolder mb-0 text-info"><?php echo $geofencedBranches; ?></h3>
                                    <p class="card-text text-muted mb-0 font-weight-bold" style="font-size: 0.85rem;">Geofenced</p>
                                </div>
                                <div class="stat-icon bg-light-info text-info">
                                    <i class="fa-solid fa-location-dot"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 col-12">
                        <div class="card stat-card">
                            <div class="card-body d-flex align-items-center justify-content-between p-2">
                                <div>
                                    <h3 class="font-weight-bolder mb-0 text-warning">100m</h3>
                                    <p class="card-text text-muted mb-0 font-weight-bold" style="font-size: 0.85rem;">Default Radius</p>
                                </div>
                                <div class="stat-icon bg-light-warning text-warning">
                                    <i class="fa-solid fa-bullseye"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main DataTable Section -->
                <section id="branch-management-section">
                    <div class="row">
                        <div class="col-12">
                            <div class="card main-card">
                                <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                                    <div>
                                        <h4 class="card-title font-weight-bold text-dark mb-0">
                                            <i class="fa-solid fa-code-branch text-primary mr-1"></i> Branch Management
                                        </h4>
                                        <small class="text-muted">Manage company branches, GPS coordinates, and geofence radius for attendance</small>
                                    </div>
                                    <div>
                                        <button type="button" class="btn btn-primary font-weight-bold shadow-sm" onclick="openAddBranchModal();">
                                            <i class="feather icon-plus mr-1"></i> Add New Branch
                                        </button>
                                    </div>
                                </div>
                                <div class="card-content">
                                    <div class="card-body card-dashboard">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-hover zero-configuration" id="branchTable">
                                                <thead>
                                                    <tr>
                                                        <th style="width: 60px;">ID</th>
                                                        <th>Branch Name</th>
                                                        <th>Landmark / Map Link</th>
                                                        <th>Address</th>
                                                        <th>Geofence Coordinates</th>
                                                        <th>Radius</th>
                                                        <th style="width: 90px;">Status</th>
                                                        <th style="width: 140px;" class="text-center">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $counter = 1;
                                                    foreach ($branches as $branch) {
                                                        $bId = $branch['branch_id'];
                                                        $bName = htmlspecialchars($branch['branch_name'] ?? '');
                                                        $bLocation = htmlspecialchars($branch['branch_location'] ?? '');
                                                        $bAddress = nl2br(htmlspecialchars($branch['branch_address'] ?? ''));
                                                        $bLat = $branch['branch_latitude'] ?? '';
                                                        $bLng = $branch['branch_longitude'] ?? '';
                                                        $bRadius = $branch['geofence_radius_meters'] ?? 100;
                                                        $bStatus = $branch['status'] ?? 1;

                                                        $isUrl = preg_match('/^(http:\/\/|https:\/\/|www\.)/i', $branch['branch_location'] ?? '');
                                                        $branchJson = htmlspecialchars(json_encode($branch), ENT_QUOTES, 'UTF-8');
                                                    ?>
                                                    <tr id="branch-row-<?php echo $bId; ?>">
                                                        <td class="font-weight-bold text-center"><?php echo $bId; ?></td>
                                                        <td>
                                                            <div class="font-weight-bold text-dark" style="font-size: 0.95rem;">
                                                                <i class="fa-solid fa-store text-primary mr-1"></i><?php echo $bName; ?>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <?php if ($isUrl) { ?>
                                                                <a href="<?php echo htmlspecialchars($branch['branch_location']); ?>" target="_blank" class="badge badge-light-primary font-weight-bold text-truncate" style="max-width: 200px; display: inline-block;">
                                                                    <i class="fa-solid fa-arrow-up-right-from-square mr-1"></i> Open Google Map
                                                                </a>
                                                            <?php } else { ?>
                                                                <span class="text-muted" style="font-size: 0.88rem;">
                                                                    <?php echo !empty($bLocation) ? $bLocation : '<em class="text-muted">Not specified</em>'; ?>
                                                                </span>
                                                            <?php } ?>
                                                        </td>
                                                        <td style="font-size: 0.86rem; max-width: 250px;">
                                                            <?php echo !empty($bAddress) ? $bAddress : '<em class="text-muted">No address provided</em>'; ?>
                                                        </td>
                                                        <td>
                                                            <?php if (!empty($bLat) && !empty($bLng)) { ?>
                                                                <div class="coord-pill mb-1">
                                                                    <i class="fa-solid fa-location-crosshairs text-info mr-1"></i>
                                                                    <span><?php echo number_format((float)$bLat, 6); ?>, <?php echo number_format((float)$bLng, 6); ?></span>
                                                                </div>
                                                                <br>
                                                                <button type="button" class="btn btn-xs btn-outline-info font-weight-bold" onclick="openPreviewModal(<?php echo $bId; ?>, '<?php echo addslashes($bName); ?>', <?php echo (float)$bLat; ?>, <?php echo (float)$bLng; ?>, <?php echo intval($bRadius); ?>);">
                                                                    <i class="fa-solid fa-map mr-1"></i> View on Map
                                                                </button>
                                                                <button type="button" class="btn btn-xs btn-outline-warning font-weight-bold ml-50" onclick="calibrateBranchDirect(<?php echo $bId; ?>, '<?php echo addslashes($bName); ?>');" title="Set branch coordinates to current GPS position">
                                                                    <i class="fa-solid fa-crosshairs mr-1"></i> Calibrate GPS
                                                                </button>
                                                            <?php } else { ?>
                                                                <span class="badge badge-light-warning">
                                                                    <i class="fa-solid fa-circle-exclamation mr-1"></i> Coordinates Not Set
                                                                </span>
                                                                <br>
                                                                <button type="button" class="btn btn-xs btn-outline-warning font-weight-bold mt-50" onclick="calibrateBranchDirect(<?php echo $bId; ?>, '<?php echo addslashes($bName); ?>');">
                                                                    <i class="fa-solid fa-crosshairs mr-1"></i> Set My GPS
                                                                </button>
                                                            <?php } ?>
                                                        </td>
                                                        <td>
                                                            <span class="badge badge-pill badge-light-primary font-weight-bold" style="font-size: 0.82rem;">
                                                                <i class="fa-solid fa-bullseye mr-1"></i><?php echo $bRadius; ?> m
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <div class="custom-control custom-switch switch-lg custom-switch-success">
                                                                <input type="checkbox" class="custom-control-input" id="statusSwitch_<?php echo $bId; ?>" onchange="toggleBranchStatus(<?php echo $bId; ?>, this.checked);" <?php echo ($bStatus == 'Active') ? 'checked' : ''; ?>>
                                                                <label class="custom-control-label" for="statusSwitch_<?php echo $bId; ?>">
                                                                    <span class="switch-text-left">Active</span>
                                                                    <span class="switch-text-right">Inactive</span>
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td class="text-center">
                                                            <button type="button" class="btn btn-icon btn-sm btn-outline-primary mr-1" title="Edit Branch" onclick='openEditBranchModal(<?php echo $branchJson; ?>);'>
                                                                <i class="feather icon-edit"></i>
                                                            </button>
                                                            <button type="button" class="btn btn-icon btn-sm btn-outline-danger" title="Delete Branch" onclick="deleteBranch(<?php echo $bId; ?>, '<?php echo addslashes($bName); ?>');">
                                                                <i class="feather icon-trash-2"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                    <?php
                                                        $counter++;
                                                    }
                                                    ?>
                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <th>ID</th>
                                                        <th>Branch Name</th>
                                                        <th>Landmark / Map Link</th>
                                                        <th>Address</th>
                                                        <th>Geofence Coordinates</th>
                                                        <th>Radius</th>
                                                        <th>Status</th>
                                                        <th class="text-center">Action</th>
                                                    </tr>
                                                </tfoot>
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

    <!-- ========================================================
         ADD / EDIT BRANCH MODAL
         ======================================================== -->
    <div class="modal fade text-left" id="branchModal" tabindex="-1" role="dialog" aria-labelledby="branchModalTitle" aria-hidden="true" data-backdrop="static">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content" style="border-radius: 16px; overflow: hidden;">
                <div class="modal-header" style="background: linear-gradient(135deg, #7367f0 0%, #9e95f5 100%); color: #fff;">
                    <h4 class="modal-title font-weight-bold text-white" id="branchModalTitle">
                        <i class="fa-solid fa-code-branch mr-1"></i> Add New Branch
                    </h4>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity: 0.9;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-2 p-md-3">
                    <form id="branchForm">
                        <input type="hidden" id="branch_id" name="branch_id" value="0">
                        <input type="hidden" id="branch_action_role" name="role" value="addBranch">

                        <div class="row">
                            <!-- Left Column: Form Details -->
                            <div class="col-lg-5 col-12 mb-2 mb-lg-0">
                                <div class="form-group mb-2">
                                    <label class="font-weight-bold text-dark" for="modal_branch_name">Branch Name <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fa-solid fa-store"></i></span>
                                        </div>
                                        <input type="text" class="form-control" id="modal_branch_name" name="branch_name" placeholder="e.g. BARDHAMAN, CHINSURAH" required>
                                    </div>
                                </div>

                                <div class="form-group mb-2">
                                    <label class="font-weight-bold text-dark" for="modal_branch_location">Landmark / Google Maps Link</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fa-solid fa-map-pin"></i></span>
                                        </div>
                                        <input type="text" class="form-control" id="modal_branch_location" name="branch_location" placeholder="e.g. Dutta Center, BC Road or https://maps.app.goo.gl/...">
                                    </div>
                                    <small class="text-muted">Enter landmark name or paste a Google Maps short/full link.</small>
                                </div>

                                <div class="form-group mb-2">
                                    <label class="font-weight-bold text-dark" for="modal_branch_address">Branch Address</label>
                                    <textarea class="form-control" id="modal_branch_address" name="branch_address" rows="3" placeholder="Enter physical street address..."></textarea>
                                </div>

                                <!-- Geofence Radius Controls -->
                                <div class="form-group mb-2 p-2 bg-light rounded">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label class="font-weight-bold text-dark mb-0">
                                            <i class="fa-solid fa-bullseye text-primary mr-1"></i> Geofence Radius (meters)
                                        </label>
                                        <span class="badge badge-primary font-weight-bold" id="radius_display_badge" style="font-size: 0.9rem;">100 m</span>
                                    </div>
                                    <input type="range" class="custom-range" id="modal_radius_slider" min="20" max="1000" step="10" value="100" oninput="syncRadiusFromSlider(this.value);">
                                    <div class="d-flex justify-content-between align-items-center mt-1">
                                        <div class="input-group input-group-sm" style="max-width: 130px;">
                                            <input type="number" class="form-control" id="modal_geofence_radius" name="geofence_radius_meters" value="100" min="10" max="5000" oninput="syncRadiusFromInput(this.value);">
                                            <div class="input-group-append"><span class="input-group-text">m</span></div>
                                        </div>
                                        <div class="d-flex" style="gap: 5px;">
                                            <span class="preset-badge" onclick="setRadiusPreset(50);">50m</span>
                                            <span class="preset-badge active" onclick="setRadiusPreset(100);">100m</span>
                                            <span class="preset-badge" onclick="setRadiusPreset(200);">200m</span>
                                            <span class="preset-badge" onclick="setRadiusPreset(250);">250m</span>
                                            <span class="preset-badge" onclick="setRadiusPreset(300);">300m</span>
                                            <span class="preset-badge" onclick="setRadiusPreset(500);">500m</span>
                                        </div>
                                    </div>
                                    <small class="text-muted d-block mt-1">Attendance will only be marked when employee is within this radius.</small>
                                </div>

                                <!-- Coordinates display / manual edit -->
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group mb-2">
                                            <label class="font-weight-bold" style="font-size: 0.8rem;" for="modal_branch_lat">Latitude</label>
                                            <input type="text" class="form-control form-control-sm font-weight-bold" id="modal_branch_lat" name="branch_latitude" placeholder="23.2399158" onchange="syncManualCoords();">
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group mb-2">
                                            <label class="font-weight-bold" style="font-size: 0.8rem;" for="modal_branch_lng">Longitude</label>
                                            <input type="text" class="form-control form-control-sm font-weight-bold" id="modal_branch_lng" name="branch_longitude" placeholder="87.8698915" onchange="syncManualCoords();">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group mb-0">
                                    <label class="font-weight-bold text-dark">Status</label>
                                    <select class="form-control" id="modal_status" name="status">
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Right Column: Interactive Map & Search -->
                            <div class="col-lg-7 col-12">
                                <div class="p-2 border rounded" style="background: #ffffff;">
                                    <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap">
                                        <span class="font-weight-bold text-dark">
                                            <i class="fa-solid fa-map-location-dot text-primary mr-1"></i> Select Location on Map
                                        </span>
                                        <button type="button" class="btn btn-xs btn-outline-primary" onclick="locateUserPosition();" title="Snap to device current GPS location">
                                            <i class="fa-solid fa-crosshairs mr-1"></i> My Location
                                        </button>
                                    </div>

                                    <!-- Smart Search Bar -->
                                    <div class="map-search-box mb-2">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-white"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                                            </div>
                                            <input type="text" class="form-control" id="mapSearchInput" placeholder="Search place name, coordinates, or paste Google Maps link..." onkeydown="if(event.key === 'Enter'){ event.preventDefault(); searchLocationOnMap(); }">
                                            <div class="input-group-append">
                                                <button class="btn btn-primary" type="button" id="mapSearchBtn" onclick="searchLocationOnMap();">
                                                    <span id="searchBtnSpinner" class="spinner-border spinner-border-sm mr-1" style="display:none;" role="status"></span>
                                                    <span>Search</span>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="map-search-dropdown" id="mapSearchResultsDropdown"></div>
                                        <small class="text-muted mt-1 d-block" style="font-size: 0.78rem;">
                                            <i class="fa-solid fa-circle-info text-info mr-1"></i> Paste Google Maps short link (<code>https://maps.app.goo.gl/...</code>), place name, or click directly on the map.
                                        </small>
                                    </div>

                                    <!-- Leaflet Map Container -->
                                    <div id="modalMap" class="map-container"></div>

                                    <!-- Marker instruction footer -->
                                    <div class="d-flex justify-content-between align-items-center mt-2 px-1 text-muted" style="font-size: 0.8rem;">
                                        <span><i class="fa-solid fa-hand-pointer text-primary mr-1"></i> Drag pin or click map to move location</span>
                                        <span id="activeCoordsText" class="font-weight-bold text-dark"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary font-weight-bold" id="saveBranchBtn" onclick="submitBranchForm();">
                        <span id="saveBtnSpinner" class="spinner-border spinner-border-sm mr-1" style="display:none;" role="status"></span>
                        <i class="feather icon-check mr-1" id="saveBtnIcon"></i> Save Branch
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================================
         PREVIEW GEOFENCE MAP MODAL
         ======================================================== -->
    <div class="modal fade text-left" id="previewModal" tabindex="-1" role="dialog" aria-labelledby="previewModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content" style="border-radius: 16px; overflow: hidden;">
                <div class="modal-header" style="background: linear-gradient(135deg, #00cfe8 0%, #7367f0 100%); color: #fff;">
                    <h5 class="modal-title text-white font-weight-bold" id="previewModalTitle">
                        <i class="fa-solid fa-map-location-dot mr-1"></i> Branch Geofence Preview
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-2">
                    <div id="previewMap" class="preview-map-container mb-2"></div>
                    <div class="d-flex justify-content-between align-items-center flex-wrap px-1 text-dark" style="font-size: 0.88rem;">
                        <div>
                            <span class="font-weight-bold mr-1">Coordinates:</span>
                            <span id="previewCoordsText" class="badge badge-light-primary font-weight-bold"></span>
                        </div>
                        <div>
                            <span class="font-weight-bold mr-1">Geofence Radius:</span>
                            <span id="previewRadiusText" class="badge badge-light-success font-weight-bold"></span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer p-1 bg-light">
                    <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
                </div>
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
    <script src="app-assets/vendors/js/extensions/sweetalert2.all.min.js"></script>
    <script src="app-assets/js/core/app-menu.js"></script>
    <script src="app-assets/js/core/app.js"></script>
    <script src="app-assets/js/scripts/components.js"></script>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <script>
        // SweetAlert2 Toast helper for non-blocking notifications
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3500,
            timerProgressBar: true
        });

        // Global Map Variables
        var modalMap = null;
        var modalMarker = null;
        var modalCircle = null;

        var previewMap = null;
        var previewMarker = null;
        var previewCircle = null;

        // Default coordinates (Chinsurah / West Bengal center)
        var defaultLat = 22.8953;
        var defaultLng = 88.3970;

        $(document).ready(function() {
            // Initialize DataTable
            if ($('.zero-configuration').length) {
                $('.zero-configuration').DataTable({
                    "order": [[0, "asc"]],
                    "pageLength": 10,
                    "language": {
                        "search": "Filter Branches:"
                    }
                });
            }

            // Invalidate map size when modal opens so tiles load perfectly
            $('#branchModal').on('shown.bs.modal', function() {
                initModalMap();
                setTimeout(function() {
                    if (modalMap) {
                        modalMap.invalidateSize();
                    }
                }, 200);
            });

            $('#previewModal').on('shown.bs.modal', function() {
                setTimeout(function() {
                    if (previewMap) {
                        previewMap.invalidateSize();
                    }
                }, 200);
            });

            // Close search dropdown on click outside
            $(document).on('click', function(e) {
                if (!$(e.target).closest('.map-search-box').length) {
                    $('#mapSearchResultsDropdown').hide();
                }
            });
        });

        /**
         * Initialize Leaflet Map inside Add/Edit Modal
         */
        function initModalMap() {
            var curLat = parseFloat($('#modal_branch_lat').val()) || defaultLat;
            var curLng = parseFloat($('#modal_branch_lng').val()) || defaultLng;
            var curRadius = parseInt($('#modal_geofence_radius').val()) || 100;

            if (!modalMap) {
                modalMap = L.map('modalMap', {
                    center: [curLat, curLng],
                    zoom: 15
                });

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(modalMap);

                // Map click listener to relocate pin
                modalMap.on('click', function(e) {
                    updateModalLocation(e.latlng.lat, e.latlng.lng, true);
                });
            } else {
                modalMap.setView([curLat, curLng], 15);
            }

            // Create or update marker
            if (!modalMarker) {
                modalMarker = L.marker([curLat, curLng], {
                    draggable: true
                }).addTo(modalMap);

                modalMarker.on('dragend', function(e) {
                    var pos = e.target.getLatLng();
                    updateModalLocation(pos.lat, pos.lng, true);
                });
            } else {
                modalMarker.setLatLng([curLat, curLng]);
            }

            // Create or update geofence circle
            if (!modalCircle) {
                modalCircle = L.circle([curLat, curLng], {
                    radius: curRadius,
                    color: '#7367f0',
                    fillColor: '#7367f0',
                    fillOpacity: 0.25,
                    weight: 2
                }).addTo(modalMap);
            } else {
                modalCircle.setLatLng([curLat, curLng]);
                modalCircle.setRadius(curRadius);
            }

            updateCoordsDisplay(curLat, curLng);
        }

        /**
         * Update modal coordinates and sync circle/marker
         */
        function updateModalLocation(lat, lng, fetchAddress) {
            lat = parseFloat(lat);
            lng = parseFloat(lng);

            $('#modal_branch_lat').val(lat.toFixed(7));
            $('#modal_branch_lng').val(lng.toFixed(7));

            if (modalMarker) {
                modalMarker.setLatLng([lat, lng]);
            }
            if (modalCircle) {
                modalCircle.setLatLng([lat, lng]);
            }
            if (modalMap) {
                modalMap.panTo([lat, lng]);
            }

            updateCoordsDisplay(lat, lng);

            // Optional reverse-geocoding to suggest address if address is currently blank
            if (fetchAddress && $('#modal_branch_address').val().trim() === '') {
                reverseGeocodeClient(lat, lng);
            }
        }

        function updateCoordsDisplay(lat, lng) {
            $('#activeCoordsText').text('Lat: ' + lat.toFixed(6) + ' | Lng: ' + lng.toFixed(6));
        }

        /**
         * Reverse geocoding via Nominatim
         */
        function reverseGeocodeClient(lat, lng) {
            $.ajax({
                url: 'https://nominatim.openstreetmap.org/reverse',
                type: 'GET',
                dataType: 'json',
                data: {
                    format: 'json',
                    lat: lat,
                    lon: lng,
                    zoom: 18,
                    addressdetails: 1
                },
                success: function(data) {
                    if (data && data.display_name) {
                        if ($('#modal_branch_address').val().trim() === '') {
                            $('#modal_branch_address').val(data.display_name);
                        }
                    }
                }
            });
        }

        /**
         * Sync radius from slider
         */
        function syncRadiusFromSlider(val) {
            val = parseInt(val) || 100;
            $('#modal_geofence_radius').val(val);
            $('#radius_display_badge').text(val + ' m');
            if (modalCircle) {
                modalCircle.setRadius(val);
            }
            updatePresetBadges(val);
        }

        /**
         * Sync radius from number input
         */
        function syncRadiusFromInput(val) {
            val = parseInt(val) || 100;
            if (val > 1000) {
                $('#modal_radius_slider').val(1000);
            } else if (val < 20) {
                $('#modal_radius_slider').val(20);
            } else {
                $('#modal_radius_slider').val(val);
            }
            $('#radius_display_badge').text(val + ' m');
            if (modalCircle) {
                modalCircle.setRadius(val);
            }
            updatePresetBadges(val);
        }

        /**
         * Set radius preset pill
         */
        function setRadiusPreset(val) {
            syncRadiusFromSlider(val);
        }

        function updatePresetBadges(val) {
            $('.preset-badge').removeClass('active');
            $('.preset-badge').each(function() {
                if (parseInt($(this).text()) === val) {
                    $(this).addClass('active');
                }
            });
        }

        /**
         * Sync manual coordinates input
         */
        function syncManualCoords() {
            var lat = parseFloat($('#modal_branch_lat').val());
            var lng = parseFloat($('#modal_branch_lng').val());
            if (!isNaN(lat) && !isNaN(lng)) {
                updateModalLocation(lat, lng, false);
            }
        }

        /**
         * Get user's current GPS location
         */
        function locateUserPosition() {
            if (!navigator.geolocation) {
                Toast.fire({ icon: 'warning', title: 'Geolocation is not supported by your browser.' });
                return;
            }

            Toast.fire({ icon: 'info', title: 'Retrieving your current position...' });
            navigator.geolocation.getCurrentPosition(function(pos) {
                var lat = pos.coords.latitude;
                var lng = pos.coords.longitude;
                updateModalLocation(lat, lng, true);
                if (modalMap) {
                    modalMap.setView([lat, lng], 16);
                }
                Toast.fire({ icon: 'success', title: 'Position located!' });
            }, function(err) {
                Toast.fire({ icon: 'error', title: 'Could not get position: ' + err.message });
            }, {
                enableHighAccuracy: true,
                timeout: 10000
            });
        }

        /**
         * One-click direct calibration from branch list
         */
        function calibrateBranchDirect(branchId, branchName) {
            if (!navigator.geolocation) {
                Toast.fire({ icon: 'error', title: 'Geolocation is not supported by your browser.' });
                return;
            }
            Toast.fire({ icon: 'info', title: 'Acquiring high-accuracy GPS fix...' });
            navigator.geolocation.getCurrentPosition(function(pos) {
                var lat = pos.coords.latitude;
                var lng = pos.coords.longitude;
                var acc = Math.round(pos.coords.accuracy);

                Swal.fire({
                    title: 'Calibrate ' + branchName + '?',
                    html: '<div style="text-align:left; font-size:13.5px; line-height:1.6;">' +
                          '<p>Align branch center coordinates with your current GPS position?</p>' +
                          '<div class="p-1 bg-light rounded font-weight-bold mb-1" style="font-size:13px;">' +
                          'Latitude: ' + lat.toFixed(6) + '<br>Longitude: ' + lng.toFixed(6) + '<br>' +
                          '<small class="text-info font-weight-normal">GPS Accuracy: ±' + acc + ' meters</small></div>' +
                          '<p class="text-success small mb-0 font-weight-bold"><i class="fa-solid fa-circle-check mr-1"></i> This allows attendance to pass within 0–10m for staff at this salon!</p>' +
                          '</div>',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonClass: 'btn btn-success font-weight-bold',
                    cancelButtonClass: 'btn btn-secondary ml-1',
                    confirmButtonText: '<i class="fa-solid fa-check mr-1"></i> Yes, Set Pin Here',
                    cancelButtonText: 'Cancel',
                    buttonsStyling: false
                }).then(function(result) {
                    if (result.value) {
                        $.ajax({
                            url: 'backendFilesFolders/branchManagementBackend',
                            type: 'POST',
                            dataType: 'json',
                            data: {
                                role: 'calibrateBranch',
                                branch_id: branchId,
                                latitude: lat,
                                longitude: lng
                            },
                            success: function(res) {
                                if (res.status === 'success') {
                                    Swal.fire({
                                        title: 'Location Calibrated!',
                                        text: res.message,
                                        icon: 'success',
                                        confirmButtonClass: 'btn btn-primary',
                                        buttonsStyling: false
                                    }).then(function() {
                                        location.reload();
                                    });
                                } else {
                                    Swal.fire({ title: 'Error', text: res.message, icon: 'error', confirmButtonClass: 'btn btn-danger', buttonsStyling: false });
                                }
                            },
                            error: function() {
                                Swal.fire({ title: 'Error', text: 'Network communication error.', icon: 'error', confirmButtonClass: 'btn btn-danger', buttonsStyling: false });
                            }
                        });
                    }
                });
            }, function(err) {
                Toast.fire({ icon: 'error', title: 'Could not get location: ' + err.message });
            }, { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 });
        }

        /**
         * Smart search: handles place name, coordinates, or Google Maps URL
         */
        function searchLocationOnMap() {
            var query = $('#mapSearchInput').val().trim();
            if (!query) {
                Toast.fire({ icon: 'warning', title: 'Please enter a location name, coordinates, or Google Maps link.' });
                return;
            }

            $('#searchBtnSpinner').show();
            $('#mapSearchBtn').prop('disabled', true);
            $('#mapSearchResultsDropdown').hide().empty();

            $.ajax({
                url: 'backendFilesFolders/branchManagementBackend',
                type: 'POST',
                dataType: 'json',
                data: {
                    role: 'resolveLocation',
                    query: query
                },
                success: function(res) {
                    $('#searchBtnSpinner').hide();
                    $('#mapSearchBtn').prop('disabled', false);

                    if (res.status === 'success') {
                        if (res.type === 'coordinates' || res.type === 'place_from_url') {
                            updateModalLocation(res.lat, res.lng, false);
                            if (modalMap) {
                                modalMap.setView([res.lat, res.lng], 16);
                            }

                            // Auto-populate fields if empty
                            if (res.address && $('#modal_branch_address').val().trim() === '') {
                                $('#modal_branch_address').val(res.address);
                            }
                            if (res.place_name && $('#modal_branch_location').val().trim() === '') {
                                $('#modal_branch_location').val(res.place_name);
                            }

                            Toast.fire({ icon: 'success', title: 'Location found: ' + (res.place_name || res.display_name) });
                        } else if (res.type === 'search_results' && res.results.length > 0) {
                            if (res.results.length === 1) {
                                var item = res.results[0];
                                updateModalLocation(item.lat, item.lng, false);
                                if (modalMap) {
                                    modalMap.setView([item.lat, item.lng], 16);
                                }
                                if ($('#modal_branch_address').val().trim() === '') {
                                    $('#modal_branch_address').val(item.display_name);
                                }
                                Toast.fire({ icon: 'success', title: 'Location found!' });
                            } else {
                                // Show dropdown list
                                var html = '';
                                res.results.forEach(function(item) {
                                    html += '<div class="map-search-item" onclick="selectSearchResult(' + item.lat + ', ' + item.lng + ', \'' + escapeHtml(item.display_name) + '\');">';
                                    html += '<i class="fa-solid fa-location-dot text-primary mr-1"></i> ' + item.display_name;
                                    html += '</div>';
                                });
                                $('#mapSearchResultsDropdown').html(html).show();
                            }
                        }
                    } else {
                        Toast.fire({ icon: 'error', title: res.message || 'Location not found.' });
                    }
                },
                error: function() {
                    $('#searchBtnSpinner').hide();
                    $('#mapSearchBtn').prop('disabled', false);
                    Toast.fire({ icon: 'error', title: 'Error connecting to location search service.' });
                }
            });
        }

        function selectSearchResult(lat, lng, displayName) {
            $('#mapSearchResultsDropdown').hide();
            updateModalLocation(lat, lng, false);
            if (modalMap) {
                modalMap.setView([lat, lng], 16);
            }
            if ($('#modal_branch_address').val().trim() === '') {
                $('#modal_branch_address').val(displayName);
            }
            Toast.fire({ icon: 'success', title: 'Location selected!' });
        }

        function escapeHtml(text) {
            return text.replace(/'/g, "\\'").replace(/"/g, '&quot;');
        }

        /**
         * Open Add Branch Modal
         */
        function openAddBranchModal() {
            $('#branchForm')[0].reset();
            $('#branch_id').val('0');
            $('#branch_action_role').val('addBranch');
            $('#branchModalTitle').html('<i class="fa-solid fa-code-branch mr-1"></i> Add New Branch');
            $('#saveBranchBtn').html('<i class="feather icon-check mr-1" id="saveBtnIcon"></i> Save Branch');

            // Defaults
            $('#modal_geofence_radius').val(100);
            $('#modal_radius_slider').val(100);
            $('#radius_display_badge').text('100 m');
            updatePresetBadges(100);
            $('#modal_status').val('1');

            $('#modal_branch_lat').val(defaultLat.toFixed(7));
            $('#modal_branch_lng').val(defaultLng.toFixed(7));

            $('#branchModal').modal('show');
        }

        /**
         * Open Edit Branch Modal - Instant & Zero Latency
         */
        function openEditBranchModal(branch) {
            if (typeof branch === 'string') {
                try {
                    branch = JSON.parse(branch);
                } catch (e) {
                    console.error('JSON parse error on branch data', e);
                }
            }

            $('#branchForm')[0].reset();
            $('#branch_id').val(branch.branch_id || 0);
            $('#branch_action_role').val('updateBranch');
            $('#branchModalTitle').html('<i class="feather icon-edit mr-1"></i> Edit Branch');
            $('#saveBranchBtn').html('<i class="feather icon-check mr-1" id="saveBtnIcon"></i> Update Branch');

            $('#modal_branch_name').val(branch.branch_name || '');
            $('#modal_branch_location').val(branch.branch_location || '');
            $('#modal_branch_address').val(branch.branch_address || '');

            var lat = parseFloat(branch.branch_latitude) || defaultLat;
            var lng = parseFloat(branch.branch_longitude) || defaultLng;
            var rad = parseInt(branch.geofence_radius_meters) || 100;
            var status = branch.status !== undefined ? branch.status : 1;

            $('#modal_branch_lat').val(lat.toFixed(7));
            $('#modal_branch_lng').val(lng.toFixed(7));
            $('#modal_geofence_radius').val(rad);
            $('#modal_radius_slider').val(rad);
            $('#radius_display_badge').text(rad + ' m');
            updatePresetBadges(rad);
            $('#modal_status').val(status);

            $('#branchModal').modal('show');
        }

        /**
         * Submit Add / Edit Form
         */
        function submitBranchForm() {
            var branchName = $('#modal_branch_name').val().trim();
            if (!branchName) {
                Toast.fire({ icon: 'warning', title: 'Please enter a Branch Name.' });
                $('#modal_branch_name').focus();
                return;
            }

            $('#saveBtnSpinner').show();
            $('#saveBtnIcon').hide();
            $('#saveBranchBtn').prop('disabled', true);

            var formData = $('#branchForm').serialize();

            $.ajax({
                url: 'backendFilesFolders/branchManagementBackend',
                type: 'POST',
                dataType: 'json',
                data: formData,
                success: function(res) {
                    $('#saveBtnSpinner').hide();
                    $('#saveBtnIcon').show();
                    $('#saveBranchBtn').prop('disabled', false);

                    if (res.status === 'success') {
                        Swal.fire({
                            title: 'Success!',
                            text: res.message,
                            icon: 'success',
                            confirmButtonClass: 'btn btn-primary',
                            buttonsStyling: false
                        }).then(function() {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            title: 'Error!',
                            text: res.message,
                            icon: 'error',
                            confirmButtonClass: 'btn btn-danger',
                            buttonsStyling: false
                        });
                    }
                },
                error: function() {
                    $('#saveBtnSpinner').hide();
                    $('#saveBtnIcon').show();
                    $('#saveBranchBtn').prop('disabled', false);
                    Swal.fire({
                        title: 'Error!',
                        text: 'An unexpected server error occurred.',
                        icon: 'error',
                        confirmButtonClass: 'btn btn-danger',
                        buttonsStyling: false
                    });
                }
            });
        }

        /**
         * Toggle Active / Inactive Status
         */
        function toggleBranchStatus(branchId, isChecked) {
    var newStatus = isChecked ? 'Active' : 'Inactive';

    $.ajax({
        url: 'backendFilesFolders/branchManagementBackend',
        type: 'POST',
        dataType: 'json',
        data: {
            role: 'updateStatus',
            branch_id: branchId,
            status: newStatus
        },
        success: function(res) {
            if (res.status === 'success') {
                Toast.fire({
                    icon: 'success',
                    title: res.message
                });
            } else {
                Toast.fire({
                    icon: 'error',
                    title: res.message || 'Update Failed'
                });

                $('#statusSwitch_' + branchId).prop('checked', !isChecked);
            }
        },
        error: function() {
            Toast.fire({
                icon: 'error',
                title: 'Network error updating status.'
            });

            $('#statusSwitch_' + branchId).prop('checked', !isChecked);
        }
    });
}

        /**
         * Delete Branch
         */
        function deleteBranch(branchId, branchName) {
            Swal.fire({
                title: 'Delete Branch?',
                text: 'Are you sure you want to delete "' + branchName + '"? This cannot be undone.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ea5455',
                cancelButtonColor: '#b8c2cc',
                confirmButtonText: 'Yes, Delete',
                cancelButtonText: 'Cancel',
                confirmButtonClass: 'btn btn-danger',
                cancelButtonClass: 'btn btn-light ml-1',
                buttonsStyling: false
            }).then(function(result) {
                if (result.value) {
                    $.ajax({
                        url: 'backendFilesFolders/branchManagementBackend',
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            role: 'deleteBranch',
                            branch_id: branchId
                        },
                        success: function(res) {
                            if (res.status === 'success') {
                                Swal.fire({
                                    title: 'Deleted!',
                                    text: res.message,
                                    icon: 'success',
                                    confirmButtonClass: 'btn btn-primary',
                                    buttonsStyling: false
                                }).then(function() {
                                    $('#branch-row-' + branchId).fadeOut(400, function() {
                                        $(this).remove();
                                    });
                                });
                            } else {
                                Swal.fire('Failed', res.message, 'error');
                            }
                        },
                        error: function() {
                            Toast.fire({ icon: 'error', title: 'Failed to delete branch.' });
                        }
                    });
                }
            });
        }

        /**
         * Open Quick Geofence Preview Map Modal
         */
        function openPreviewModal(branchId, branchName, lat, lng, radius) {
            $('#previewModalTitle').html('<i class="fa-solid fa-map-location-dot mr-1"></i> ' + branchName + ' - Geofence Boundary');
            $('#previewCoordsText').text(lat.toFixed(6) + ', ' + lng.toFixed(6));
            $('#previewRadiusText').text(radius + ' meters');

            $('#previewModal').modal('show');

            setTimeout(function() {
                if (!previewMap) {
                    previewMap = L.map('previewMap', {
                        center: [lat, lng],
                        zoom: 16
                    });

                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19,
                        attribution: '&copy; OpenStreetMap contributors'
                    }).addTo(previewMap);
                } else {
                    previewMap.setView([lat, lng], 16);
                }

                if (!previewMarker) {
                    previewMarker = L.marker([lat, lng]).addTo(previewMap);
                } else {
                    previewMarker.setLatLng([lat, lng]);
                }

                if (!previewCircle) {
                    previewCircle = L.circle([lat, lng], {
                        radius: radius,
                        color: '#7367f0',
                        fillColor: '#7367f0',
                        fillOpacity: 0.25,
                        weight: 2
                    }).addTo(previewMap);
                } else {
                    previewCircle.setLatLng([lat, lng]);
                    previewCircle.setRadius(radius);
                }

                previewMarker.bindPopup('<b>' + branchName + '</b><br>Geofence Radius: ' + radius + 'm').openPopup();
                previewMap.invalidateSize();
            }, 300);
        }

        /**
         * Copy SQL block to clipboard
         */
        function copySqlToClipboard() {
            var text = $('#sqlCodeBlock').text();
            navigator.clipboard.writeText(text).then(function() {
                Toast.fire({ icon: 'success', title: 'SQL query copied to clipboard!' });
            }).catch(function() {
                Toast.fire({ icon: 'info', title: 'Please manually select and copy the SQL code.' });
            });
        }
    </script>
</body>
</html>
