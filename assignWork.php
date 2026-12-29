<?php
ob_start();
session_start();
// Normalize only known platform identifiers; never use raw input as a table name.
if (!function_exists('assignWorkCanonicalPlatform')) {
    function assignWorkCanonicalPlatform($value) {
        if (!is_string($value)) return null;
        $key = strtolower(preg_replace('/[\s_-]+/u', '', trim($value)) ?? '');
        $platforms = [
            'lenstax' => 'Lenstax',
            'lenspedia' => 'Lenspedia',
            'lenspediamemes' => 'LenspediaMemes',
            'purifylooks' => 'PurifyLooks',
            'ticto' => 'Ticto',
            'gaaoo' => 'Gaaoo',
            'eveningdesk' => 'Eveningdesk',
            'stonechips' => 'Stonechips',
            'revobin' => 'RevoBin',
            'solardharti' => 'SolarDharti',
            'floorsathi' => 'FloorSathi',
            'chakraplus' => 'ChakraPlus',
            'wheelslap' => 'Wheelslap',
        ];
        return $platforms[$key] ?? null;
    }
}

if (!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id'] == "") {
    echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=logout'>";
} else {
    include 'base/databaseConnection.php';
    if (in_array(130, $user_roles)) {
        if ($_SESSION['userDataLenstaxCrm']['user_role'] == "1" || $_SESSION['userDataLenstaxCrm']['user_role'] == "7") {
            $errMsg = '<p class="text-danger">Select Employee, Assign Work and submit.</p>';
            if (isset($_GET['errMsg']) && $_GET['errMsg'] != "") {
                $errMsg = '<p class="text-success">' . htmlspecialchars($_GET['errMsg'], ENT_QUOTES, 'UTF-8') . '</p>';
            }
            $mainPageName = "Dashboard";
            $subPageName = "Assign Work";

            // Fetch work descriptions for the dropdown
            $workDescriptionsQuery = mysqli_query($conn, "SELECT id, platform, work_description FROM work_description_master ORDER BY platform, work_description");
            $workDescriptionsByPlatform = [];
            while ($row = mysqli_fetch_assoc($workDescriptionsQuery)) {
                $platform = assignWorkCanonicalPlatform($row['platform']);
                if ($platform === null) continue;
                $workDescriptionsByPlatform[$platform][] = [
                    'description' => $row['work_description']
                ];
            }
            $workDescriptionsJson = json_encode($workDescriptionsByPlatform, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE);

            // Fetch Roles
            $rolesQuery = mysqli_query($conn, "SELECT id, role FROM role_master WHERE id not in ('1') and status=1");
            $rolesList = [];
            $devIds = [];
            //$multitaskingIds = [14, 18]; // Hardcoded to always include both 14 and 18
            while ($r = mysqli_fetch_assoc($rolesQuery)) {
                if ($r['id'] == 8 || $r['id'] == 9) {
                    $devIds[] = $r['id'];
                } elseif ($r['id'] == 14 || $r['id'] == 18) { // Designation IDs for Multitasking Staff
                    // Skip individual addition, handled by the hardcoded array above
                } else {
                    $rolesList[] = ['id' => $r['id'], 'name' => strtoupper($r['role'])];
                }
            }
            if (!empty($devIds)) {
                $rolesList[] = ['id' => implode(',', $devIds), 'name' => 'DEVELOPER'];
            }
            // if (!empty($multitaskingIds)) {
            //     $rolesList[] = ['id' => implode(',', $multitaskingIds), 'name' => 'MULTITASKING STAFF'];
            // }
            usort($rolesList, function ($a, $b) {
                return strcmp($a['name'], $b['name']);
            });
            $rolesJson = json_encode($rolesList, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE);

            // Fetch Branches
            $branchQuery = mysqli_query($conn, "SELECT branch_id, branch_name FROM branch_details WHERE status='Active' ORDER BY branch_name ASC");
            $branchesList = [];
            while ($b = mysqli_fetch_assoc($branchQuery)) {
                $branchesList[] = ['id' => $b['branch_id'], 'name' => strtoupper($b['branch_name'])];
            }
            $branchesJson = json_encode($branchesList, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE);
            ?>
            <!DOCTYPE html>
            <html class="loading" lang="en" data-textdirection="ltr">

            <head>
                <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
                <meta http-equiv="X-UA-Compatible" content="IE=edge">
                <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
                <meta name="author" content="Lenstax">
                <title><?php echo $subPageName; ?> | Lenstax</title>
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
                <link rel="stylesheet" type="text/css" href="app-assets/vendors/croppie/croppie.css">
                <style>
                    .modal-sm-blog {
                        max-width: 914px !important;
                    }

                    .assignment-card {
                        border: 1px solid #e0e0e0;
                        border-radius: 8px;
                        padding: 20px;
                        margin-bottom: 20px;
                        background-color: #fff;
                        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
                    }

                    body.glass-dark-mode .assignment-card {
                        background-color: #ffffff00;
                    }
                </style>
            </head>

            <body class="vertical-layout vertical-menu-modern 2-columns  navbar-floating footer-static  " data-open="click"
                data-menu="vertical-menu-modern" data-col="2-columns">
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
                                                <h4 class="card-title d-flex align-items-center">Assign Work <a
                                                        href="workAssignManagement" target="_blank"><button type="button"
                                                            class="btn btn-outline-danger round waves-effect ml-1 waves-light btn-sm"><span><i
                                                                    class="feather icon-plus"></i></span>Add Work
                                                            Description</button></a></h4>

                                                <?php echo $errMsg; ?>
                                            </div>
                                            <div class="card-content">
                                                <div class="card-body">
                                                    <form class="form form-horizontal" id="formId"
                                                        action="backendFilesFolders/assignWorkBackend" method="POST"
                                                        enctype="multipart/form-data">
                                                        <div class="form-body" id="assignWorkContainer">
                                                            <div class="row mb-2">
                                                                <div class="col-12">
                                                                    <div class="card shadow-none border">
                                                                        <div class="card-body py-1">
                                                                            <div class="form-group row mb-0 align-items-center">
                                                                                <div class="col-md-2">
                                                                                    <span class="font-weight-bold">Target
                                                                                        Dates</span>
                                                                                    <button type="button"
                                                                                        class="btn btn-icon btn-flat-primary btn-sm ml-1"
                                                                                        onclick="addGlobalDateInput()"
                                                                                        title="Add Date">Add More Dates <i
                                                                                            class="feather icon-plus"></i></button>
                                                                                </div>
                                                                                <div class="col-md-10 d-flex flex-wrap align-items-center"
                                                                                    id="globalDateContainer">
                                                                                    <div class="position-relative has-icon-left mr-1 mb-1"
                                                                                        style="width: 200px;">
                                                                                        <input type="date" name="global_dates[]"
                                                                                            class="form-control global-date-input"
                                                                                            required>
                                                                                        <div class="form-control-position"><i
                                                                                                class="fa fa-calendar"></i></div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div id="cardsWrapper">
                                                                <!-- Cards will be added here -->
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-md-8 offset-md-5">
                                                                <button type="button" id="addCardBtn"
                                                                    class="btn btn-outline-primary round mr-1 mb-1 waves-effect waves-light"
                                                                    onclick="addAssignmentCard()"><span><i
                                                                            class="feather icon-plus-square"></i></span> Add New
                                                                    Card</button>
                                                                <button type="button" onclick="assignWork();" id="submitButton"
                                                                    class="btn bg-gradient-success mr-1 mb-1 waves-effect waves-light">Submit</button>
                                                                <button style="display:none;" id="loadingButton"
                                                                    class="btn btn-danger mb-1" type="button" disabled>
                                                                    <span class="spinner-border spinner-border-sm" role="status"
                                                                        aria-hidden="true"></span>
                                                                    Loading...
                                                                </button>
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
                <script src="blog/jquery.min.js"></script>
                <script src="https://cdn.ckeditor.com/4.6.2/full/ckeditor.js"></script>
                <script src="app-assets/vendors/js/vendors.min.js"></script>
                <script src="app-assets/vendors/js/forms/select/select2.full.min.js"></script>
                <script src="app-assets/js/core/app-menu.js"></script>
                <script src="app-assets/js/core/app.js"></script>
                <script src="app-assets/js/scripts/components.js"></script>
                <script src="app-assets/vendors/croppie/croppie.js"></script>
                <script src="app-assets/js/scripts/forms/select/form-select2.js"></script>
                <script>
                    const workDescriptionsByPlatform = <?php echo $workDescriptionsJson; ?>;
                    const rolesList = <?php echo $rolesJson; ?>;
                    const branchesList = <?php echo $branchesJson; ?>;

                    let cardIndex = 0;

                    $(document).ready(function () {
                        // Add the first card by default
                        addAssignmentCard();
                    });

                    function formatUser(state) {
                        if (!state.id) { return state.text; }
                        var element = $(state.element);
                        var name = element.data('name');
                        var role = element.data('role');
                        if (name && role) {
                            return $('<span><b>' + name + '</b> (' + role + ')</span>');
                        }
                        return state.text;
                    }

                    function fetchUsersByRole(cIndex) {
                        var roles = $(`#roleSelect_${cIndex}`).val();
                        var branch = $(`#branchSelect_${cIndex}`).val();
                        if (roles != "") {
                            $.ajax({
                                type: "POST",
                                url: "backendFilesFolders/getUsersByRole",
                                data: { roles: roles, branch: branch },
                                success: function (response) {
                                    $(`#card_${cIndex} .user-select-dropdown`).html(response);
                                    $(`#card_${cIndex} .user-select-container`).show();
                                    $(`#card_${cIndex} .user-select-dropdown`).select2({
                                        templateResult: formatUser,
                                        templateSelection: formatUser
                                    });
                                    // Refresh organization selectors whenever selected employees change.
                                    $(`#card_${cIndex} .user-select-dropdown`)
                                        .off('change.organizations')
                                        .on('change.organizations', function () {
                                            renderEmployeeOrganizations(cIndex);
                                        });

                                    // Keep the existing out-time validation unchanged.
                                    $(`#card_${cIndex} .user-select-dropdown`)
                                        .off('change.outtime')
                                        .on('change.outtime', function () {
                                            checkCardOutTime(cIndex);
                                        });

                                    renderEmployeeOrganizations(cIndex);
                                    checkCardOutTime(cIndex);
                                }
                            });
                        }
                        else {
                            $(`#card_${cIndex} .user-select-container`).hide();
                        }
                    }

                    /**
                     * Build one independent organization multi-select for each selected employee.
                     * Organizations are loaded from organization_master using dedicated_manager.
                     */
                    function renderEmployeeOrganizations(cIndex) {
                        const card = $(`#card_${cIndex}`);
                        const selectedUsers = card.find('.user-select-dropdown').val() || [];
                        const container = $(`#organizationContainer_${cIndex}`);

                        container.empty();

                        if (!selectedUsers.length) {
                            updateOrganizationRequirement(cIndex);
                            return;
                        }

                        selectedUsers.forEach(function (employeeId) {
                            const selectedOption = card.find(
                                `.user-select-dropdown option[value="${employeeId}"]`
                            );
                            const employeeLabel = selectedOption.text() || ('Employee ' + employeeId);
                            const safeEmployeeId = String(employeeId).replace(/[^0-9]/g, '');

                            const block = $(`
                                <div class="col-12 mb-1 organization-employee-block"
                                     data-employee-id="${safeEmployeeId}">
                                    <div class="form-group row mb-1">
                                        <div class="col-md-2">
                                            <span class="font-weight-bold">Organization</span>
                                            <small class="d-block text-muted">${$('<div>').text(employeeLabel).html()}</small>
                                        </div>
                                        <div class="col-md-10">
                                            <select
                                                class="select2 form-control organization-select"
                                                name="assignments[${cIndex}][organizations][${safeEmployeeId}][]"
                                                multiple="multiple"
                                                data-employee-id="${safeEmployeeId}"
                                                data-loaded="0"
                                                style="width:100%;">
                                            </select>
                                            <small class="text-muted">
                                                Select the organization(s) allocated to this employee. Required only for Lenstax work.
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            `);

                            container.append(block);

                            const organizationSelect = block.find('.organization-select');
                            organizationSelect.select2({
                                placeholder: 'Loading organizations...',
                                width: '100%'
                            });

                            $.ajax({
                                type: 'POST',
                                url: 'backendFilesFolders/getOrganizationsByEmployee',
                                data: { employee_id: safeEmployeeId },
                                dataType: 'json',
                                success: function (response) {
                                    organizationSelect.empty();

                                    if (response && response.status === 'success' &&
                                        Array.isArray(response.organizations)) {
                                        response.organizations.forEach(function (organization) {
                                            organizationSelect.append(
                                                new Option(organization.name, organization.id, false, false)
                                            );
                                        });
                                        organizationSelect.attr('data-loaded', '1');
                                        organizationSelect.select2({
                                            placeholder: response.organizations.length
                                                ? 'Select Organization(s)'
                                                : 'No organizations allocated to this employee',
                                            width: '100%'
                                        });
                                    } else {
                                        organizationSelect.attr('data-loaded', '1');
                                        organizationSelect.select2({
                                            placeholder: 'No organizations found',
                                            width: '100%'
                                        });
                                    }

                                    updateOrganizationRequirement(cIndex);
                                },
                                error: function () {
                                    organizationSelect.empty();
                                    organizationSelect.attr('data-loaded', '0');
                                    organizationSelect.select2({
                                        placeholder: 'Could not load organizations. Please refresh and try again.',
                                        width: '100%'
                                    });
                                    updateOrganizationRequirement(cIndex);
                                }
                            });
                        });

                        updateOrganizationRequirement(cIndex);
                    }

                    /**
                     * Organization selection is mandatory for every selected employee
                     * only when at least one work item in this card uses Lenstax.
                     */
                    function updateOrganizationRequirement(cIndex) {
                        const card = $(`#card_${cIndex}`);
                        const hasLenstax = card.find('.platform-select').toArray().some(function (element) {
                            return String($(element).val() || '').toLowerCase() === 'lenstax';
                        });

                        card.find('.organization-select').each(function () {
                            $(this).prop('required', hasLenstax);
                        });
                    }

                    // Re-evaluate the organization requirement when platform selections change.
                    $(document).on('change', '.platform-select', function () {
                        const card = $(this).closest('.assignment-card');
                        const cardId = card.attr('id') || '';
                        const cIndex = cardId.replace('card_', '');
                        if (cIndex !== '') {
                            updateOrganizationRequirement(cIndex);
                        }
                    });

                    function addAssignmentCard() {
                        let currentCardId = `card_${cardIndex}`;
                        let cIndex = cardIndex;

                        let roleOptions = `<option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select Role</option>`;
                        rolesList.forEach(role => {
                            roleOptions += `<option value="${role.id}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;${role.name}</option>`;
                        });

                        let branchOptions = `<option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select Branch</option>`;
                        branchesList.forEach(branch => {
                            branchOptions += `<option value="${branch.id}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;${branch.name}</option>`;
                        });

                        let cardHtml = `
                <div class="assignment-card" id="${currentCardId}">
                    <div class="d-flex justify-content-between align-items-center mb-2 border-bottom pb-1">
                        <h5 class="text-primary">Assignment Set ${cardIndex + 1}</h5>
                        <button type="button" class="btn btn-icon btn-flat-danger btn-sm" onclick="removeCard('${currentCardId}')" title="Remove Card"><i class="feather icon-trash"></i></button>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group row">
                                <div class="col-md-2"><span>Select Branch</span></div>
                                <div class="col-md-4">
                                    <div class="position-relative has-icon-left">
                                        <select class="select2 form-control" id="branchSelect_${cardIndex}">
                                            ${branchOptions}
                                        </select>
                                        <div class="form-control-position"><i class="fa fa-building"></i></div>
                                    </div>
                                </div>
                                <div class="col-md-2"><span>Select Role</span></div>
                                <div class="col-md-4">
                                    <div class="position-relative has-icon-left">
                                        <select class="select2 form-control" id="roleSelect_${cardIndex}">
                                            ${roleOptions}
                                        </select>
                                        <div class="form-control-position"><i class="fa fa-users"></i></div>
                                    </div>
                                </div>
                            </div>
                            <div class="user-select-container" style="display:none;">
                                <div class="form-group row">
                                    <div class="col-md-2"><span>Select User</span></div>
                                    <div class="col-md-10">
                                        <div class="position-relative has-icon-left">
                                            <select class="select2 form-control user-select-dropdown" name="assignments[${cardIndex}][selectUserId][]" multiple="multiple">
                                            </select>
                                            <div class="form-control-position"><i class="fa fa-user"></i></div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Each selected employee gets an independent organization selector. -->
                                <div class="row" id="organizationContainer_${cardIndex}"></div>
                            </div>
                        </div>
                    </div>
                    <div class="work-items-wrapper" id="workItems_${cIndex}">
                        <!-- Work items go here -->
                    </div>
                    <div class="text-center mt-2">
                        <button type="button" class="btn btn-sm btn-outline-success btn-add-work" onclick="addWorkItem(${cIndex})"><i class="feather icon-plus"></i> Add Work Description</button>
                    </div>
                </div>`;

                        $('#cardsWrapper').append(cardHtml);

                        // Initialize Select2 for the new card
                        $(`#${currentCardId} .select2`).select2();

                        // Bind change event directly
                        $(`#roleSelect_${cIndex}`).on('change', function () {
                            fetchUsersByRole(cIndex);
                        });
                        $(`#branchSelect_${cIndex}`).on('change', function () {
                            fetchUsersByRole(cIndex);
                        });

                        // Add one default work item
                        addWorkItem(cIndex);

                        cardIndex++;
                    }

                    function addWorkItem(cIndex) {
                        let workIndex = new Date().getTime() + Math.floor(Math.random() * 1000); // Unique ID
                        let rowId = `workRow_${workIndex}`;
                        let isCardBlocked = $(`#card_${cIndex} .out-time-alert`).length > 0;
                        let disabledAttr = isCardBlocked ? 'disabled' : '';

                        $(`#workItems_${cIndex}`).append(`
                    <div class="row dynamic-field" id="${rowId}">
                        <div class="col-2">
                            <div class="form-group row">                            
                                <div class="col-md-12">
                                    <div class="position-relative has-icon-left">
                                        <select class="select2 form-control platform-select" name="assignments[${cIndex}][works][${workIndex}][platform]" onchange="updateWorkDescriptions('${rowId}')" ${disabledAttr} required>
                                            <option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select Platform</option>
                                            <option value="Lenstax">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Lenstax</option>
                                            <option value="Lenspedia">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Lenspedia</option>
                                            <option value="LenspediaMemes">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;LenspediaMemes</option>
                                            <option value="PurifyLooks">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;PurifyLooks</option>
                                            <option value="Ticto">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Ticto</option>
                                            <option value="Gaaoo">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Gaaoo</option>
                                            <option value="Eveningdesk">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Eveningdesk</option>
                                            <option value="Stonechips">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Stonechips</option>
                                            <option value="RevoBin">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;RevoBin</option>
                                            <option value="SolarDharti">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;SolarDharti</option>
                                            <option value="FloorSathi">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;FloorSathi</option>
                                            <option value="ChakraPlus">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ChakraPlus</option>
                                            <option value="Wheelslap">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Wheelslap</option>
                                        </select>
                                        <div class="form-control-position">
                                            <i class="fa fa-cogs"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-group row">                            
                                <div class="col-md-12">
                                    <div class="position-relative has-icon-left">
                                        <select class="select2 form-control work-description-select" name="assignments[${cIndex}][works][${workIndex}][description]" ${disabledAttr} required>
                                            <option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select a platform first</option>
                                        </select>
                                        <div class="form-control-position">
                                            <i class="feather icon-edit-1"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-2">
                            <input type="text" class="form-control" name="assignments[${cIndex}][works][${workIndex}][count]" placeholder="Count / Message" ${disabledAttr}>
                        </div>
                        <div class="col-3 mt-50">
                            <label class="btn btn-sm btn-outline-info mb-0" style="cursor:pointer;">
                                <i class="feather icon-paperclip"></i> Attach PDF
                                <input type="file" name="assignments[${cIndex}][works][${workIndex}][pdf]" accept="application/pdf" style="display:none;" onchange="showPdfName(this)" ${disabledAttr}>
                            </label>
                            <small class="pdf-file-name text-muted ml-50"></small>
                        </div>
                        <div class="col-1 text-center">
                            <button type="button" class="btn btn-danger btn-sm" onclick="removeWorkRow('${rowId}')"><i class="feather icon-trash-2"></i></button>
                        </div>
                    </div>
                `);
                        $(`#${rowId} .select2`).select2();
                    }

                    function addGlobalDateInput() {
                        let dateIndex = new Date().getTime() + Math.floor(Math.random() * 1000);
                        let rowId = `globalDateRow_${dateIndex}`;

                        let lastDateInput = $('#globalDateContainer .global-date-input').last().val();
                        let nextDateValue = "";

                        if (lastDateInput) {
                            let parts = lastDateInput.split('-');
                            if (parts.length === 3) {
                                let d = new Date(parts[0], parts[1] - 1, parts[2]);
                                d.setDate(d.getDate() + 1);
                                let year = d.getFullYear();
                                let month = ("0" + (d.getMonth() + 1)).slice(-2);
                                let day = ("0" + d.getDate()).slice(-2);
                                nextDateValue = `${year}-${month}-${day}`;
                            }
                        }

                        $('#globalDateContainer').append(`
                    <div class="position-relative has-icon-left mr-1 mb-50 mt-50 d-flex align-items-center" id="${rowId}" style="width: 240px;">
                        <input type="date" name="global_dates[]" class="form-control global-date-input shadow-sm" style="border-radius: 8px; border: 1px solid #d9d9d9;" value="${nextDateValue}" required>
                        <div class="form-control-position"><i class="fa fa-calendar text-primary"></i></div>
                        <button type="button" class="btn btn-icon btn-danger btn-sm ml-50 shadow-sm" style="border-radius: 8px;" onclick="removeDateRow('${rowId}')" title="Remove Date"><i class="feather icon-trash-2"></i></button>
                    </div>
                `);
                    }

                    function updateWorkDescriptions(rowId) {
                        const platformSelect = $(`#${rowId} .platform-select`);
                        const descriptionSelect = $(`#${rowId} .work-description-select`);
                        const selectedPlatform = platformSelect.val();

                        descriptionSelect.empty(); // Clear existing options

                        if (selectedPlatform && workDescriptionsByPlatform[selectedPlatform]) {
                            descriptionSelect.append('<option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select Description</option>');
                            workDescriptionsByPlatform[selectedPlatform].forEach(item => {
                                descriptionSelect.append(new Option(item.description, item.description));
                            });
                        } else {
                            descriptionSelect.append('<option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select a platform first</option>');
                        }
                    }

                    function removeWorkRow(rowId) {
                        $('#' + rowId).remove();
                    }

                    function removeDateRow(rowId) {
                        $('#' + rowId).remove();
                        checkAllCardsOutTime();
                    }

                    function removeCard(cardId) {
                        $('#' + cardId).remove();
                        updateSubmitButtonState();
                    }

                    function getGlobalDates() {
                        let dates = [];
                        $('.global-date-input').each(function () {
                            let val = $(this).val();
                            if (val && dates.indexOf(val) === -1) {
                                dates.push(val);
                            }
                        });
                        return dates;
                    }

                    function checkCardOutTime(cIndex) {
                        let card = $(`#card_${cIndex}`);
                        if (card.length === 0) return;

                        let selectedUsers = card.find('.user-select-dropdown').val() || [];
                        let dates = getGlobalDates();

                        // If no user or no date selected yet, clear alert and re-enable fields
                        if (selectedUsers.length === 0 || dates.length === 0) {
                            card.find('.out-time-alert').remove();
                            card.find('.platform-select, .work-description-select, input[name*="[count]"]').prop('disabled', false);
                            card.find('.btn-add-work').prop('disabled', false);
                            card.removeClass('border-danger');
                            updateSubmitButtonState();
                            return;
                        }

                        $.ajax({
                            type: 'POST',
                            url: 'backendFilesFolders/assignWorkBackend',
                            data: {
                                action: 'checkOutTime',
                                user_ids: selectedUsers,
                                dates: dates
                            },
                            dataType: 'json',
                            success: function (res) {
                                card.find('.out-time-alert').remove();
                                if (res && res.hasOutTime && res.blockedUsers && res.blockedUsers.length > 0) {
                                    // Out-time recorded: deactivate input field and select field
                                    let blockedList = res.blockedUsers.map(function (u) {
                                        return `<b>${u.name}</b> (Date: ${u.date})`;
                                    }).join(', ');

                                    let alertHtml = `
                                <div class="alert alert-danger py-1 px-2 mb-2 out-time-alert shadow-sm" style="border-left: 4px solid #ea5455;">
                                    <i class="feather icon-slash mr-1"></i>
                                    <strong>Out-Time Recorded:</strong> Employee out-time has already been recorded in the system for ${blockedList}. No new tasks can be assigned for that day. Input and select fields have been deactivated.
                                </div>
                            `;
                                    card.find('.work-items-wrapper').before(alertHtml);

                                    // Deactivate input & select fields
                                    card.find('.platform-select, .work-description-select, input[name*="[count]"]').prop('disabled', true);
                                    card.find('.btn-add-work').prop('disabled', true);
                                    card.addClass('border-danger');
                                } else {
                                    // Re-activate input & select fields
                                    card.find('.platform-select, .work-description-select, input[name*="[count]"]').prop('disabled', false);
                                    card.find('.btn-add-work').prop('disabled', false);
                                    card.removeClass('border-danger');
                                }
                                updateSubmitButtonState();
                            },
                            error: function () {
                                updateSubmitButtonState();
                            }
                        });
                    }

                    function checkAllCardsOutTime() {
                        $('.assignment-card').each(function () {
                            let cardId = $(this).attr('id');
                            if (cardId && cardId.indexOf('card_') !== -1) {
                                let cIndex = cardId.replace('card_', '');
                                checkCardOutTime(cIndex);
                            }
                        });
                    }

                    function updateSubmitButtonState() {
                        let hasBlockedCards = $('.out-time-alert').length > 0;
                        let submitBtn = $('#submitButton');
                        if (hasBlockedCards) {
                            submitBtn.prop('disabled', true).addClass('disabled').attr('title', 'Out-time recorded for one or more selected employees.');
                        } else {
                            submitBtn.prop('disabled', false).removeClass('disabled').removeAttr('title');
                        }
                    }

                    // Re-check whenever any target date input is changed
                    $(document).on('change', '.global-date-input', function () {
                        checkAllCardsOutTime();
                    });

                    function showPdfName(input) {
                        var fileName = input.files.length > 0 ? input.files[0].name : '';
                        $(input).closest('.col-3').find('.pdf-file-name').text(fileName);
                    }

                    function assignWork() {
                        if ($('.out-time-alert').length > 0) {
                            alert('Cannot assign work: Out-time has already been recorded in the system for one or more selected employees for the chosen date.');
                            return false;
                        }
                        const form = document.getElementById("formId");
                        if (!form.reportValidity()) return false;
                        const cards = $('.assignment-card');
                        if (!cards.length || cards.toArray().some(card => !($(card).find('.user-select-dropdown').val() || []).length || !$(card).find('.dynamic-field').length)) {
                            alert('Select at least one employee and work item for every assignment card.');
                            return false;
                        }

                        // Client-side check: if Lenstax is selected, every selected employee
                        // must have at least one organization selected.
                        let organizationValidationFailed = false;
                        cards.each(function () {
                            const card = $(this);
                            const hasLenstax = card.find('.platform-select').toArray().some(function (element) {
                                return String($(element).val() || '').toLowerCase() === 'lenstax';
                            });

                            if (!hasLenstax) return;

                            const selectedEmployees = card.find('.user-select-dropdown').val() || [];
                            selectedEmployees.forEach(function (employeeId) {
                                const organizationSelect = card.find(
                                    `.organization-select[data-employee-id="${employeeId}"]`
                                );

                                if (!organizationSelect.length ||
                                    organizationSelect.attr('data-loaded') !== '1' ||
                                    !(organizationSelect.val() || []).length) {
                                    organizationValidationFailed = true;
                                }
                            });
                        });

                        if (organizationValidationFailed) {
                            alert('For Lenstax work, select at least one organization for every selected employee. If organizations are still loading, please wait and try again.');
                            return false;
                        }

                        document.getElementById("submitButton").style.display = "none";
                        document.getElementById("loadingButton").style.display = "inline-block";
                        form.submit();
                    }
                </script>
            </body>

            </html>
            <?php
        } else {
            echo "<script>alert('You Dont Have Permission To Access This Page.');location.href='index';</script>";
        }
    } else {
        echo "<script>alert('You Dont Have Permission To Access This Module.');location.href='index';</script>";
    }
}
?>