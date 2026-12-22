$(document).ready(function () {

  var isRtl;
  if ( $('html').attr('data-textdirection') == 'rtl' ) {
    isRtl = true;
  } else {
    isRtl = false;
  }

  //  Rendering badge in status column
  var customBadgeHTML = function (params)
  {
    var color = "";
    if(params.value == "Complete")
    {
      color = "success"
      return "<div class='badge badge-pill badge-light-" + color + "' >" + params.value + "</div>"
    }
    else if(params.value == "Bill Uploading")
    {
      color = "success"
      return "<div class='badge badge-pill badge-light-" + color + "' >" + params.value + "</div>";
    }
    else if(params.value == "Client Side Pending")
    {
      color = "danger";
      return "<div class='badge badge-pill badge-light-" + color + "' >" + params.value + "</div>";
    }
    else if(params.value == "Match/Mismatch")
    {
      color = "danger";
      return "<div class='badge badge-pill badge-light-" + color + "' >" + params.value + "</div>";
    }
    else if(params.value == "Processing")
    {
      color = "warning";
      return "<div class='badge badge-pill badge-light-" + color + "' >" + params.value + "</div>";
    }
    else if(params.value == "Pending")
    {
      color = "warning";
      return "<div class='badge badge-pill badge-light-" + color + "' >" + params.value + "</div>";
    }
    else if(params.value == "Audited")
    {
      color = "success";
      return "<div class='badge badge-pill badge-light-" + color + "' >" + params.value + "</div>";
    }
    else if(params.value == "Non Audited")
    {
      color = "danger";
      return "<div class='badge badge-pill badge-light-" + color + "' >" + params.value + "</div>";
    }
    else if(params.value == "NA")
    {
      color = "warning";
      return "<div class='badge badge-pill badge-light-" + color + "' >" + params.value + "</div>";
    }
  }

  //  Rendering bullet in verified column
  var customBulletHTML = function (params) {
    var color = "";
    if (params.value == true) {
      color = "success"
      return "<div class='bullet bullet-sm bullet-" + color + "' >" + "</div>"
    } else if (params.value == false) {
      color = "secondary";
      return "<div class='bullet bullet-sm bullet-" + color + "' >" + "</div>"
    }
  }

  // Renering Icons in Actions column
  var customIconsHTML = function (params) {
    var usersIcons = document.createElement("span");
    var editIconHTML = "<a href='#'><i class= 'users-edit-icon feather icon-edit-1 mr-50'></i></a>"
    var deleteIconHTML = document.createElement('i');
    var attr = document.createAttribute("class")
    attr.value = "users-delete-icon feather icon-trash-2"
    deleteIconHTML.setAttributeNode(attr);
    // selected row delete functionality
    deleteIconHTML.addEventListener("click", function () {
      deleteArr = [
        params.data
      ];
      // var selectedData = gridOptions.api.getSelectedRows();
      gridOptions.api.updateRowData({
        remove: deleteArr
      });
    });
    usersIcons.appendChild($.parseHTML(editIconHTML)[0]);
    usersIcons.appendChild(deleteIconHTML);
    return usersIcons
  }

  //  Rendering avatar in username column
  var customAvatarHTML = function (params)
  {
    return "<a href='manageOrganization?activeTab=information&value=" + params.data.manageLink + "' target='_blank'>" + params.value + "</a>";
  } 

  // ag-grid
  /*** COLUMN DEFINE ***/

  var columnDefs = [{
      headerName: 'ID',
      field: 'organization_id',
      width: 125,
      filter: true
    },
    {
      headerName: 'Organization Name',
      field: 'organization_name',
      filter: true,
      width: 300,
    cellRenderer: customAvatarHTML,
    },
    {
      headerName: 'Customer Name',
      field: 'customer_name',
      filter: true,
      width: 275,
    },
    {
      headerName: 'Dedicated Manager',
      field: 'dedicated_manager',
      filter: true,
      width: 275,
    },
    {
      headerName: 'Opening Balance',
      field: 'opening_balane',
      filter: true,
      width: 200,
    },
    {
      headerName: 'Prof. Fees',
      field: 'prof_fees',
      filter: true,
      width: 200,
    },
    {
      headerName: 'Tax Amt',
      field: 'tax_amount',
      filter: true,
      width: 200,
    },
    {
      headerName: 'Total Prof. Fees',
      field: 'total_prof_fees',
      filter: true,
      width: 200,
    },
    {
      headerName: 'Paid Prof. Fees',
      field: 'paid_prof_fees',
      filter: true,
      width: 200,
    },
    {
      headerName: 'Total Govt. Fees',
      field: 'total_govt_fees',
      filter: true,
      width: 200,
    },
    {
      headerName: 'Paid Govt. Fees',
      field: 'paid_govt_fees',
      filter: true,
      width: 200,
    },
    {
      headerName: 'Total Other Fees',
      field: 'total_other_fees',
      filter: true,
      width: 200,
    },
    {
      headerName: 'Paid Other Fees',
      field: 'paid_other_fees',
      filter: true,
      width: 200,
    },
    {
      headerName: 'Closing Balance',
      field: 'closing_balance',
      filter: true,
      width: 200,
    },
    {
      headerName: 'Actions',
      field: 'transactions',
      width: 150,
      cellRenderer: customIconsHTML,
    }
  ];

  /*** GRID OPTIONS ***/
  var gridOptions = {
    defaultColDef: {
      sortable: true
    },
    enableRtl: isRtl,
    columnDefs: columnDefs,
    rowSelection: "multiple",
    floatingFilter: true,
    filter: true,
    pagination: true,
    paginationPageSize: 20,
    pivotPanelShow: "always",
    colResizeDefault: "shift",
    animateRows: true,
    resizable: true
  };
  if (document.getElementById("myGrid")) {
    /*** DEFINED TABLE VARIABLE ***/
    var gridTable = document.getElementById("myGrid");

    /*** GET TABLE DATA FROM URL ***/
    agGrid
      .simpleHttpRequest({
        url: "reportFeesCollectionWiseBackend"
      })
      .then(function (data) {
        gridOptions.api.setRowData(data);
      });

    /*** FILTER TABLE ***/
    function updateSearchQuery(val) {
      gridOptions.api.setQuickFilter(val);
    }

    $(".ag-grid-filter").on("keyup", function () {
      updateSearchQuery($(this).val());
    });

    /*** CHANGE DATA PER PAGE ***/
    function changePageSize(value) {
      gridOptions.api.paginationSetPageSize(Number(value));
    }

    $(".sort-dropdown .dropdown-item").on("click", function () {
      var $this = $(this);
      changePageSize($this.text());
      $(".filter-btn").text("1 - " + $this.text() + " of 50");
    });

    /*** EXPORT AS CSV BTN ***/
    $(".ag-grid-export-btn").on("click", function (params) {
      gridOptions.api.exportDataAsCsv();
    });

    //  filter data function
    var filterData = function agSetColumnFilter(column, val) {
      var filter = gridOptions.api.getFilterInstance(column)
      var modelObj = null
      if (val !== "all") {
        modelObj = {
          type: "equals",
          filter: val
        }
      }
      filter.setModel(modelObj)
      gridOptions.api.onFilterChanged()
    }
    //  filter inside role
    $("#organization-list").on("change", function () {
      var usersListRole = $("#organization-list").val();
      filterData("organization_name", usersListRole)
    }); 
    //  filter inside dedicatedManager
    $("#users-list-dedicatedManager").on("change", function () {
      var usersListDedicatedManager = $("#users-list-dedicatedManager").val();
      filterData("dedicated_manager", usersListDedicatedManager)
    });
    // filter reset
    $(".users-data-filter").click(function () {
      $('#organizationType').prop('selectedIndex', 0);
      $('#organizationType').change();
      $('#natureBusiness').prop('selectedIndex', 0);
      $('#natureBusiness').change();
      $('#auditStatus').prop('selectedIndex', 0);
      $('#auditStatus').change();
      $('#gstType').prop('selectedIndex', 0);
      $('#gstType').change();
      $('#positivityType').prop('selectedIndex', 0);
      $('#positivityType').change();
      $('#leadSource').prop('selectedIndex', 0);
      $('#leadSource').change();
      $('#district').prop('selectedIndex', 0);
      $('#district').change();
      $('#users-list-dedicatedManager').prop('selectedIndex', 0);
      $('#users-list-dedicatedManager').change();
    });

    /*** INIT TABLE ***/
    new agGrid.Grid(gridTable, gridOptions);
  }
  // users language select
  if ($("#users-language-select2").length > 0) {
    $("#users-language-select2").select2({
      dropdownAutoWidth: true,
      width: '100%'
    });
  }
  // users music select
  if ($("#users-music-select2").length > 0) {
    $("#users-music-select2").select2({
      dropdownAutoWidth: true,
      width: '100%'
    });
  }
  // users movies select
  if ($("#users-movies-select2").length > 0) {
    $("#users-movies-select2").select2({
      dropdownAutoWidth: true,
      width: '100%'
    });
  }
  // users birthdate date
  if ($(".birthdate-picker").length > 0) {
    $('.birthdate-picker').pickadate({
      format: 'mmmm, d, yyyy'
    });
  }
  // Input, Select, Textarea validations except submit button validation initialization
  if ($(".users-edit").length > 0) {
    $("input,select,textarea").not("[type=submit]").jqBootstrapValidation();
  }
});
