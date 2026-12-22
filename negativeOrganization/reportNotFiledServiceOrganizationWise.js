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
		else if(params.value == "Not Audited")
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
  var customAvatarHTML = function (params) {
    return "<span class='avatar'><img src='" + params.data.avatar + "' height='32' width='32'></span>" + params.value
  }

  // ag-grid
  /*** COLUMN DEFINE ***/

  var columnDefs = [{
      headerName: 'ID',
      field: 'id',
      width: 225,
      filter: true,
      checkboxSelection: false,
      headerCheckboxSelectionFilteredOnly: true,
      headerCheckboxSelection: true,
    },
    {
      headerName: 'Organization',
      field: 'organization',
      filter: true,
      width: 300,
    },
    {
      headerName: 'Customer Name',
      field: 'customerName',
      filter: true,
      width: 275,
    },
    {
      headerName: 'Dedicated Manager',
      field: 'dedicatedManager',
      filter: true,
      width: 275,
    }, 
    {
      headerName: 'Service Name',
      field: 'serviceName',
      filter: true,
      width: 275,
    },
    {
      headerName: 'Service Group Name',
      field: 'serviceGroupName',
      filter: true,
      width: 275,
    },
    {
      headerName: 'Service Cycle',
      field: 'serviceCycle',
      filter: true,
      width: 175,
    },
    {
      headerName: 'Period',
      field: 'period',
      filter: true,
      width: 200,
    },
    {
      headerName: 'Audited',
      field: 'audited',
      filter: true,
      width: 170,
      cellRenderer: customBadgeHTML,
      cellStyle: {
        "text-align": "center"
      }
    },
    {
      headerName: 'Service Status',
      field: 'serviceStatus',
      filter: true,
      width: 200,
      cellRenderer: customBadgeHTML,
      cellStyle: {
        "text-align": "center"
      }
    },
    {
      headerName: 'Assign To',
      field: 'assigned',
      filter: true,
      width: 275,
    },
    {
      headerName: 'Due Date',
      field: 'due',
      filter: true,
      width: 170,
    },
    {
      headerName: 'Filing Date',
      field: 'filing',
      filter: true,
      width: 200,
    },
    {
      headerName: 'Last Modify',
      field: 'modify',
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
        url: "reportNotFiledServiceOrganizationWiseBackend"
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
    $("#users-list-role").on("change", function () {
      var usersListRole = $("#users-list-role").val();
      filterData("organization", usersListRole)
    });
    //  filter inside verified
    $("#users-list-verified").on("change", function () {
      var usersListVerified = $("#users-list-verified").val();
      filterData("serviceStatus", usersListVerified)
    });
    //  filter inside group
    $("#users-list-group").on("change", function () {
      var usersListStatus = $("#users-list-group").val();
      filterData("serviceGroupName", usersListStatus)
    });
    //  filter inside status
    $("#users-list-status").on("change", function () {
      var usersListStatus = $("#users-list-status").val();
      filterData("serviceName", usersListStatus)
    });
    //  filter inside department
    $("#users-list-department").on("change", function () {
      var usersListDepartment = $("#users-list-department").val();
      filterData("assigned", usersListDepartment)
    });
    //  filter inside dedicatedManager
    $("#users-list-dedicatedManager").on("change", function () {
      var usersListDedicatedManager = $("#users-list-dedicatedManager").val();
      filterData("dedicatedManager", usersListDedicatedManager)
    });
    // filter reset
    $(".users-data-filter").click(function () {
      $('#users-list-role').prop('selectedIndex', 0);
      $('#users-list-role').change();
      $('#users-list-status').prop('selectedIndex', 0);
      $('#users-list-status').change();
      $('#users-list-verified').prop('selectedIndex', 0);
      $('#users-list-verified').change();
      $('#users-list-department').prop('selectedIndex', 0);
      $('#users-list-department').change();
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
