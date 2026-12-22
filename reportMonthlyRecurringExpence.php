<?php
ob_start();
session_start();
if (!isset($_SESSION['userDataLenstaxCrm']['user_id'])) {
    echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=logout'>";
    exit;
}

include 'base/databaseConnection.php';

$mainPageName = "Reports";
$subPageName = "Monthly Recurring Expense Report";

// --- Month / Year Filter ---
$filterMonth = isset($_GET['filter_month']) ? sprintf("%02d", (int)$_GET['filter_month']) : date('m');
$filterYear  = isset($_GET['filter_year'])  ? (int)$_GET['filter_year']                  : (int)date('Y');
$filterMonthLabel = date('F Y', mktime(0, 0, 0, $filterMonth, 1, $filterYear));

// --- Data Fetching ---
$expense_items = [];
$query = "
    SELECT
        i.item_name,
        i.item_amount,
        SUM(p.amount_paid) as total_amount_paid,
        GROUP_CONCAT(p.id SEPARATOR ',') as payment_ids,
        GROUP_CONCAT(p.payment_date SEPARATOR ', ') as payment_dates,
        GROUP_CONCAT(p.payment_proof_image SEPARATOR ',') as payment_proof_images,
        GROUP_CONCAT(p.payment_method SEPARATOR ', ') as payment_methods,
        GROUP_CONCAT(p.notes SEPARATOR '; ') as payment_notes
    FROM
        monthly_recurring_expance_item i
    LEFT JOIN
        monthly_recurring_expense_payments p
    ON
        i.id = p.item_id AND p.payment_year = '$filterYear' AND p.payment_month = '$filterMonth'
    WHERE i.status = '1'
    GROUP BY i.id, i.item_name, i.item_amount
    ORDER BY 
        i.item_name ASC
";
$result = mysqli_query($conn, $query);
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $expense_items[] = $row;
    }
}

$totalDue = 0;
$totalPaid = 0;

?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title><?php echo $subPageName; ?> | Lenstax</title>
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <style>
        .filter-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
            padding: 1.25rem 2rem;
            background: #ffffff;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02);
            margin-bottom: 1.5rem;
            border: 1px solid rgba(226, 232, 240, 0.8);
        }
        .filter-bar select {
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            padding: 0.5rem 1rem;
            font-size: 0.88rem;
            font-weight: 600;
            background-color: #f8fafc;
            color: #334155;
        }
        .modal-proof-carousel .carousel-item img {
            max-height: 70vh;
            object-fit: contain;
            margin: auto;
        }
        .modal-proof-carousel .carousel-control-prev-icon,
        .modal-proof-carousel .carousel-control-next-icon {
            background-color: rgba(0, 0, 0, 0.5);
            border-radius: 50%;
        }
    </style>
</head>
<body class="vertical-layout vertical-menu-modern 2-columns navbar-floating footer-static" data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
    <?php include 'base/header.php'; ?>
    <?php include 'base/menubar.php'; ?>

    <div class="app-content content">
        <div class="content-wrapper">
            <?php include 'base/breadcrumb.php'; ?>
            <div class="content-body">
                <section id="basic-datatable">
                    <div class="filter-bar">
                        <h4 class="card-title mb-0"><i class="fa-solid fa-filter text-primary"></i> Filter Report</h4>
                        <form method="GET" class="d-flex align-items-center" style="gap:10px; margin-left: auto;">
                            <select name="filter_month" class="form-control" style="width:170px;">
                                <?php for ($m = 1; $m <= 12; $m++):
                                    $monthValue = sprintf('%02d', $m);
                                    $monthLabel = date('F', mktime(0, 0, 0, $m, 1));
                                    $selected = ($monthValue == $filterMonth) ? 'selected' : '';
                                    echo "<option value=\"$monthValue\" $selected>$monthLabel</option>";
                                endfor; ?>
                            </select>
                            <select name="filter_year" class="form-control" style="width:130px;">
                                <?php
                                $currentYear = (int)date('Y');
                                for ($y = $currentYear ; $y <= $currentYear + 3; $y++):
                                    $selected = ($y == $filterYear) ? 'selected' : '';
                                    echo "<option value=\"$y\" $selected>$y</option>";
                                endfor; ?>
                            </select>
                            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-magnifying-glass"></i> Show</button>
                        </form>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header"><h4 class="card-title">Report for <b class="text-info"><?php echo $filterMonthLabel; ?></b></h4></div>
                                <div class="card-content">
                                    <div class="card-body card-dashboard">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered dataex-html5-selectors">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Item Name</th>
                                                        <th>Amount Due</th>
                                                        <th>Amount Paid</th>
                                                        <th>Payment Date</th>
                                                        <th>Payment Method</th>
                                                        <th>Payment Proof</th>
                                                        <th>Notes</th>
                                                        <th>Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $counter = 1;
                                                    foreach ($expense_items as $item):
                                                        $amountDue = (float)$item['item_amount'];
                                                        $amountPaid = (float)$item['total_amount_paid'];
                                                        $totalDue += $amountDue;
                                                        $totalPaid += $amountPaid;

                                                        $status = '<span class="badge badge-light-danger">Unpaid</span>';
                                                        if ($amountPaid >= $amountDue && $amountDue > 0) {
                                                            $status = '<span class="badge badge-light-success">Paid</span>';
                                                        } elseif ($amountPaid > 0) {
                                                            $status = '<span class="badge badge-light-warning">Partially Paid</span>';
                                                        }
                                                    ?>
                                                        <tr>
                                                            <td><?php echo $counter++; ?></td>
                                                            <td><?php echo htmlspecialchars($item['item_name']); ?></td>
                                                            <td><?php echo number_format($amountDue, 2); ?></td>
                                                            <td class="<?php echo ($amountPaid > 0) ? 'text-success font-weight-bold' : ''; ?>"><?php echo number_format($amountPaid, 2); ?></td>
                                                            <td><?php echo $item['payment_dates'] ? htmlspecialchars($item['payment_dates']) : 'N/A'; ?></td>
                                                            <td><?php echo htmlspecialchars($item['payment_methods'] ?? 'N/A'); ?></td>
                                                            <td>
                                                                <?php if (!empty($item['payment_ids'])): ?>
                                                                    <button type="button" class="btn btn-sm btn-outline-info" onclick="showProofsModal('<?php echo htmlspecialchars($item['payment_proof_images']); ?>')">
                                                                        View Proofs
                                                                    </button>
                                                                <?php else: ?>
                                                                    N/A
                                                                <?php endif; ?>
                                                            </td>
                                                            <td><?php echo htmlspecialchars($item['payment_notes'] ?? 'N/A'); ?></td>
                                                            <td><?php echo $status; ?></td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <th colspan="2" class="text-right">TOTALS:</th>
                                                        <th><?php echo number_format($totalDue, 2); ?></th>
                                                        <th><?php echo number_format($totalPaid, 2); ?></th>
                                                        <th colspan="5"></th>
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

    <!-- Proofs Modal -->
    <div class="modal fade" id="proofsModal" tabindex="-1" role="dialog" aria-labelledby="proofsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="proofsModalLabel">Payment Proofs</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="proofsCarousel" class="carousel slide modal-proof-carousel" data-ride="carousel">
                        <div class="carousel-inner" id="proofsCarouselInner">
                            <!-- Carousel items will be injected here by JavaScript -->
                        </div>
                        <a class="carousel-control-prev" href="#proofsCarousel" role="button" data-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span><span class="sr-only">Previous</span>
                        </a>
                        <a class="carousel-control-next" href="#proofsCarousel" role="button" data-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span><span class="sr-only">Next</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="sidenav-overlay"></div>
    <div class="drag-target"></div>

    <footer class="footer footer-static footer-light">
        <p class="clearfix blue-grey lighten-2 mb-0">
            <span class="float-md-left d-block d-md-inline-block mt-25">COPYRIGHT &copy; 2019
                <a class="text-bold-800 grey darken-2" href="https://1.envato.market/pixinvent_portfolio" target="_blank">Pixinvent,</a> All rights Reserved
            </span>
            <button class="btn btn-primary btn-icon scroll-top" type="button"><i class="feather icon-arrow-up"></i></button>
        </p>
    </footer>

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
        function showProofsModal(imageFilenames) {
            const carouselInner = document.getElementById('proofsCarouselInner');
            carouselInner.innerHTML = ''; // Clear previous images

            if (!imageFilenames) {
                carouselInner.innerHTML = '<div class="carousel-item active"><p class="text-center">No proofs available.</p></div>';
                $('#proofsModal').modal('show');
                return;
            }

            const images = imageFilenames.trim().split(',');
            images.forEach((filename, index) => {
                if (filename.trim() !== '') {
                    const itemDiv = document.createElement('div');
                    itemDiv.className = 'carousel-item' + (index === 0 ? ' active' : '');
                    itemDiv.innerHTML = `<img src="${filename.trim()}" class="d-block w-100" alt="Proof Image">`;
                    carouselInner.appendChild(itemDiv);
                }
            });

            $('#proofsModal').modal('show');
        }
    </script>
</body>
</html>
<?php ob_end_flush(); ?>