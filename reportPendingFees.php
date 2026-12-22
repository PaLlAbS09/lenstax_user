<?php
    ob_start();
    session_start();

    if (
        !isset($_SESSION['userDataLenstaxCrm']['user_id']) ||
        $_SESSION['userDataLenstaxCrm']['user_id'] == ""
    )
    {
        header("Location: logout");
        exit;
    }

    include 'base/databaseConnection.php';

    $mainPageName = "Report Details";
    $subPageName = "Pending Fees Report";
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>Pending Fees Report | Lenstax</title>

        <link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
        <link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.ico">

        <link
            href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600"
            rel="stylesheet"
        >

        <link rel="stylesheet" href="app-assets/vendors/css/vendors.min.css">
        <link rel="stylesheet" href="app-assets/vendors/css/tables/datatable/datatables.min.css">
        <link rel="stylesheet" href="app-assets/css/bootstrap.css">
        <link rel="stylesheet" href="app-assets/css/bootstrap-extended.css">
        <link rel="stylesheet" href="app-assets/css/colors.css">
        <link rel="stylesheet" href="app-assets/css/components.css">
        <link rel="stylesheet" href="app-assets/css/themes/dark-layout.css">
        <link rel="stylesheet" href="app-assets/css/themes/semi-dark-layout.css">
        <link rel="stylesheet" href="app-assets/css/core/menu/menu-types/vertical-menu.css">
        <link rel="stylesheet" href="app-assets/css/core/colors/palette-gradient.css">
        <link rel="stylesheet" href="assets/css/style.css">

        <style>
            #pendingFeesTable_wrapper .report-toolbar
            {
                display: flex;
                align-items: center;
                justify-content: space-between;
                flex-wrap: wrap;
                gap: 15px;
                margin-bottom: 20px;
            }

            #pendingFeesTable_wrapper .dt-buttons
            {
                display: inline-flex;
                flex-wrap: wrap;
                gap: 0;
            }

            #pendingFeesTable_wrapper .dt-buttons .btn
            {
                background: #b5c0cc;
                border: 1px solid #b5c0cc;
                border-radius: 0;
                color: #ffffff;
                padding: 10px 24px;
                margin: 0;
                font-size: 14px;
                font-weight: 500;
                box-shadow: none;
            }

            #pendingFeesTable_wrapper .dt-buttons .btn:first-child
            {
                border-radius: 6px 0 0 6px;
            }

            #pendingFeesTable_wrapper .dt-buttons .btn:last-child
            {
                border-radius: 0 6px 6px 0;
            }

            #pendingFeesTable_wrapper .dt-buttons .btn:hover,
            #pendingFeesTable_wrapper .dt-buttons .btn:focus
            {
                background: #738397;
                border-color: #738397;
                color: #ffffff;
            }

            #pendingFeesTable_wrapper .dataTables_length,
            #pendingFeesTable_wrapper .dataTables_filter
            {
                margin: 0;
            }

            #pendingFeesTable_wrapper .dataTables_length label,
            #pendingFeesTable_wrapper .dataTables_filter label
            {
                margin-bottom: 0;
            }

            #pendingFeesTable_wrapper .table-responsive
            {
                margin-bottom: 15px;
            }

            #pendingFeesTable
            {
                width: 100% !important;
            }

            #pendingFeesTable th,
            #pendingFeesTable td
            {
                vertical-align: middle;
            }

            #pendingFeesTable .fees-column
            {
                text-align: right;
                white-space: nowrap;
            }

            #pendingFeesTable tfoot th
            {
                font-weight: 600;
            }

            .report-export-note
            {
                color: #6c757d;
                font-size: 12px;
                margin-bottom: 20px;
            }

            @media (max-width: 767px)
            {
                #pendingFeesTable_wrapper .report-toolbar
                {
                    align-items: flex-start;
                    flex-direction: column;
                }

                #pendingFeesTable_wrapper .dataTables_filter
                {
                    text-align: left;
                }
            }
        </style>
    </head>

    <body
        class="vertical-layout vertical-menu-modern 2-columns navbar-floating footer-static"
        data-open="click"
        data-menu="vertical-menu-modern"
        data-col="2-columns"
    >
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
                                        <h4 class="card-title">
                                            Pending Fees Report
                                        </h4>
                                    </div>

                                    <div class="card-content">
                                        <div class="card-body card-dashboard">
                                            <div
                                                id="pendingFeesError"
                                                class="alert alert-danger"
                                                role="alert"
                                                style="display: none;"
                                            ></div>

                                            <p class="report-export-note">
                                                Copy, PDF and Print include the current
                                                page and its subtotal. Increase the
                                                number of rows shown to export more rows.
                                            </p>

                                            <table
                                                class="table table-bordered mb-0"
                                                id="pendingFeesTable"
                                            >
                                                <thead>
                                                    <tr class="table-info">
                                                        <th>Id</th>
                                                        <th>Organization Name</th>
                                                        <th>Customer Name</th>
                                                        <th>Professional Fees</th>
                                                        <th>Government Fees</th>
                                                        <th>Others Fees</th>
                                                        <th>Total Fees</th>
                                                    </tr>
                                                </thead>

                                                <tbody></tbody>

                                                <tfoot>
                                                    <tr class="table-info">
                                                        <th></th>
                                                        <th></th>
                                                        <th>Total</th>
                                                        <th id="footerProfessionalFees">0.00</th>
                                                        <th id="footerGovernmentFees">0.00</th>
                                                        <th id="footerOthersFees">0.00</th>
                                                        <th id="footerTotalFees">0.00</th>
                                                    </tr>
                                                </tfoot>
                                            </table>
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

        <script src="app-assets/vendors/js/tables/datatable/datatables.min.js"></script>
        <script src="app-assets/vendors/js/tables/datatable/datatables.bootstrap4.min.js"></script>

        <script src="app-assets/vendors/js/tables/datatable/datatables.buttons.min.js"></script>
        <script src="app-assets/vendors/js/tables/datatable/buttons.bootstrap.min.js"></script>

        <script src="app-assets/vendors/js/tables/datatable/pdfmake.min.js"></script>
        <script src="app-assets/vendors/js/tables/datatable/vfs_fonts.js"></script>

        <script src="app-assets/vendors/js/tables/datatable/buttons.html5.min.js"></script>
        <script src="app-assets/vendors/js/tables/datatable/buttons.print.min.js"></script>

        <script src="app-assets/js/core/app-menu.js"></script>
        <script src="app-assets/js/core/app.js"></script>
        <script src="app-assets/js/scripts/components.js"></script>

        <script type="text/javascript">
            $(document).ready(function () {
                var table;
                var requestFailed = false;
                var pageTotals = [0, 0, 0, 0];

                function showError(message)
                {
                    $("#pendingFeesError")
                        .text(message)
                        .show();
                }

                function plainText(value)
                {
                    var element = document.createElement("div");

                    element.innerHTML = value == null ? "" : String(value);

                    return (element.textContent || "")
                        .replace(/\s+/g, " ")
                        .trim();
                }

                function numericValue(value)
                {
                    var text = plainText(value);
                    var isNegative = /^\(.*\)$/.test(text);

                    var number = parseFloat(
                        text.replace(/[^0-9.\-]/g, "")
                    );

                    if (!isFinite(number))
                    {
                        return 0;
                    }

                    return isNegative ? -Math.abs(number) : number;
                }

                function formatAmount(value)
                {
                    return value.toLocaleString("en-IN", {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });
                }

                function resetFooter()
                {
                    $("#footerProfessionalFees").text("0.00");
                    $("#footerGovernmentFees").text("0.00");
                    $("#footerOthersFees").text("0.00");
                    $("#footerTotalFees").text("0.00");
                }

                function exportOptions()
                {
                    return {
                        columns: [0, 1, 2, 3, 4, 5, 6],

                        modifier: {
                            page: "current",
                            search: "applied",
                            order: "applied",
                            selected: null
                        },

                        format: {
                            body: function (data, row, column)
                            {
                                var text = plainText(data);

                                // Protect copied spreadsheet cells from formulas.
                                if (
                                    column < 3 &&
                                    /^[=+\-@]/.test(text)
                                )
                                {
                                    return "'" + text;
                                }

                                return text;
                            },

                            footer: function (data, column)
                            {
                                if (column === 2)
                                {
                                    return "Page subtotal";
                                }

                                if (column >= 3)
                                {
                                    return formatAmount(
                                        pageTotals[column - 3]
                                    );
                                }

                                return "";
                            }
                        }
                    };
                }

                if (
                    !$.fn.DataTable ||
                    !$.fn.dataTable.Buttons
                )
                {
                    showError(
                        "DataTables or its Buttons extension could not load. " +
                        "Please check the JavaScript file paths."
                    );

                    return;
                }

                if (
                    !$.fn.dataTable.ext.buttons.copyHtml5 ||
                    !$.fn.dataTable.ext.buttons.pdfHtml5 ||
                    !$.fn.dataTable.ext.buttons.print ||
                    !window.pdfMake
                )
                {
                    showError(
                        "Export files could not load. Check buttons.html5.min.js, " +
                        "buttons.print.min.js, pdfmake.min.js and vfs_fonts.js."
                    );

                    return;
                }

                table = $("#pendingFeesTable").DataTable({
                    processing: true,
                    serverSide: true,
                    autoWidth: false,

                    pageLength: 10,

                    lengthMenu: [
                        [10, 25, 50, 100],
                        [10, 25, 50, 100]
                    ],

                    searchDelay: 600,

                    order: [
                        [0, "asc"]
                    ],

                    dom:
                        '<"report-toolbar"B>' +
                        '<"report-toolbar"lf>' +
                        '<"table-responsive"tr>' +
                        '<"row"' +
                            '<"col-sm-12 col-md-5"i>' +
                            '<"col-sm-12 col-md-7"p>' +
                        '>',

                    buttons: [
                        {
                            extend: "copyHtml5",
                            text: "Copy",
                            title: "Pending Fees Report | Lenstax",
                            header: true,
                            footer: true,
                            exportOptions: exportOptions()
                        },
                        {
                            extend: "pdfHtml5",
                            text: "PDF",
                            title: "Pending Fees Report | Lenstax",
                            filename: "Lenstax_Pending_Fees_Report",
                            orientation: "landscape",
                            pageSize: "A4",
                            header: true,
                            footer: true,

                            messageTop:
                                "Current page only | Amounts in INR",

                            exportOptions: exportOptions(),

                            customize: function (doc)
                            {
                                doc.pageMargins = [25, 35, 25, 35];
                                doc.defaultStyle.fontSize = 9;

                                doc.styles.title = {
                                    fontSize: 16,
                                    bold: true,
                                    alignment: "center",
                                    margin: [0, 0, 0, 15]
                                };

                                doc.styles.tableHeader = {
                                    bold: true,
                                    fontSize: 9,
                                    color: "#ffffff",
                                    fillColor: "#40566f"
                                };

                                doc.styles.tableFooter = {
                                    bold: true,
                                    fontSize: 9,
                                    fillColor: "#e8eef5"
                                };

                                doc.content.forEach(function (item) {
                                    if (!item.table)
                                    {
                                        return;
                                    }

                                    item.table.widths = [
                                        "5%",
                                        "23%",
                                        "20%",
                                        "14%",
                                        "14%",
                                        "11%",
                                        "13%"
                                    ];

                                    item.table.body.forEach(function (row) {
                                        for (
                                            var column = 3;
                                            column < row.length;
                                            column++
                                        )
                                        {
                                            if (
                                                typeof row[column] !== "object" ||
                                                row[column] === null
                                            )
                                            {
                                                row[column] = {
                                                    text: row[column]
                                                };
                                            }

                                            row[column].alignment = "right";
                                        }
                                    });
                                });

                                doc.footer = function (currentPage, pageCount)
                                {
                                    return {
                                        text:
                                            "Page " + currentPage +
                                            " of " + pageCount,
                                        alignment: "right",
                                        margin: [0, 10, 25, 0],
                                        fontSize: 8,
                                        color: "#666666"
                                    };
                                };
                            }
                        },
                        {
                            extend: "print",
                            text: "Print",
                            title: "Pending Fees Report | Lenstax",
                            header: true,
                            footer: true,
                            autoPrint: true,

                            messageTop:
                                "<p>Current page only | Amounts in INR</p>",

                            exportOptions: exportOptions(),

                            customize: function (win)
                            {
                                $(win.document.head).append(
                                    "<style>" +
                                        "@page {" +
                                            "size: A4 landscape;" +
                                            "margin: 12mm;" +
                                        "}" +
                                        "body {" +
                                            "font-family: Arial, sans-serif;" +
                                            "font-size: 11px;" +
                                            "color: #222;" +
                                            "background: #fff;" +
                                        "}" +
                                        "h1 {" +
                                            "font-size: 20px;" +
                                            "text-align: center;" +
                                            "margin-bottom: 18px;" +
                                        "}" +
                                        "table {" +
                                            "width: 100%;" +
                                            "border-collapse: collapse;" +
                                        "}" +
                                        "table th, table td {" +
                                            "border: 1px solid #ccc;" +
                                            "padding: 8px;" +
                                        "}" +
                                        "table th:nth-child(n+4)," +
                                        "table td:nth-child(n+4) {" +
                                            "text-align: right;" +
                                        "}" +
                                        "thead {" +
                                            "display: table-header-group;" +
                                        "}" +
                                        "tfoot {" +
                                            "display: table-row-group;" +
                                            "font-weight: bold;" +
                                        "}" +
                                        "tr {" +
                                            "break-inside: avoid;" +
                                        "}" +
                                    "</style>"
                                );
                            }
                        }
                    ],

                    columnDefs: [
                        {
                            targets: [3, 4, 5, 6],
                            className: "fees-column"
                        }
                    ],

                    language: {
                        search: "Search:",
                        lengthMenu: "Show _MENU_ entries",
                        emptyTable: "No pending fees found.",
                        zeroRecords: "No matching records found."
                    },

                    ajax: {
                        url: "reportPendingFeesBackend",
                        type: "POST",

                        beforeSend: function ()
                        {
                            requestFailed = false;

                            $("#pendingFeesError")
                                .hide()
                                .text("");

                            if (table)
                            {
                                table.buttons().enable(false);
                            }
                        },

                        dataSrc: function (json)
                        {
                            if (
                                json.error ||
                                !Array.isArray(json.data)
                            )
                            {
                                requestFailed = true;
                                resetFooter();

                                showError(
                                    "The backend returned an invalid report response."
                                );

                                return [];
                            }

                            $("#footerProfessionalFees").text(
                                json.footerProfessionalFees != null
                                    ? json.footerProfessionalFees
                                    : "0.00"
                            );

                            $("#footerGovernmentFees").text(
                                json.footerGovernmentFees != null
                                    ? json.footerGovernmentFees
                                    : "0.00"
                            );

                            $("#footerOthersFees").text(
                                json.footerOthersFees != null
                                    ? json.footerOthersFees
                                    : "0.00"
                            );

                            $("#footerTotalFees").text(
                                json.footerTotalFees != null
                                    ? json.footerTotalFees
                                    : "0.00"
                            );

                            return json.data;
                        },

                        error: function ()
                        {
                            requestFailed = true;
                            resetFooter();

                            if (table)
                            {
                                table.buttons().enable(false);
                            }

                            $("#pendingFeesTable_processing").hide();

                            showError(
                                "Unable to load pending fees. Please check " +
                                "reportPendingFeesBackend.php and the server error log."
                            );
                        }
                    },

                    drawCallback: function ()
                    {
                        var api = this.api();

                        pageTotals = [0, 0, 0, 0];

                        [3, 4, 5, 6].forEach(function (column, index) {
                            api.cells(
                                null,
                                column,
                                {
                                    page: "current"
                                }
                            ).render("display").each(function (value) {
                                pageTotals[index] += numericValue(value);
                            });
                        });

                        api.buttons().enable(
                            !requestFailed &&
                            api.rows({ page: "current" }).count() > 0
                        );
                    }
                });
            });
        </script>
    </body>
</html>