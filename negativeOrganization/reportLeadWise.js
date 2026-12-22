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
		if(params.value == "Proceed To Customer")
		{
			color = "success"
			return "<div class='badge badge-pill badge-light-" + color + "' >" + params.value + "</div>"
		}
		else if(params.value == "Positive")
		{
			color = "success"
			return "<div class='badge badge-pill badge-light-" + color + "' >" + params.value + "</div>"
		}
		else if(params.value == "Wrong Lead")
		{
			color = "danger";
			return "<div class='badge badge-pill badge-light-" + color + "' >" + params.value + "</div>"
		}
		else if(params.value == "Negetive")
		{
			color = "danger";
			return "<div class='badge badge-pill badge-light-" + color + "' >" + params.value + "</div>"
		}
		else if(params.value == "Process")
		{
			color = "warning";
			return "<div class='badge badge-pill badge-light-" + color + "' >" + params.value + "</div>"
		}
		else if(params.value == "Pending")
		{
			color = "warning";
			return "<div class='badge badge-pill badge-light-" + color + "' >" + params.value + "</div>"
		}
		else if(params.value == "Audited")
		{
			color = "success";
			return "<div class='badge badge-pill badge-light-" + color + "' >" + params.value + "</div>"
		}
		else if(params.value == "Not Audited")
		{
			color = "danger";
			return "<div class='badge badge-pill badge-light-" + color + "' >" + params.value + "</div>"
		}
		else if(params.value == "NA")
		{
			color = "warning";
			return "<div class='badge badge-pill badge-light-" + color + "' >" + params.value + "</div>"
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

	//Renering Icons in Actions column
	var customIconsHTML = function (params)
	{
		var usersIcons = document.createElement("span");
		var editIconHTML = "<a href='leadDetailsView?value="+params.value+";'><i class= 'users-edit-icon feather icon-edit-1 mr-50'></i></a>";
		var deleteIconHTML = "<a href='#'><i class= 'users-view-icon feather icon-eye mr-50'></i></a>";
		usersIcons.appendChild($.parseHTML(editIconHTML)[0]);
		usersIcons.appendChild($.parseHTML(deleteIconHTML)[0]);
		return usersIcons;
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
      width: 300,
      filter: true,
      checkboxSelection: false,
      headerCheckboxSelectionFilteredOnly: false,
      headerCheckboxSelection: false,
    },
    {
      headerName: 'Customer Name',
      field: 'name',
      filter: true,
      width: 300,
    },
    {
      headerName: 'Address',
      field: 'address',
      filter: true,
      width: 300,
    },
    {
      headerName: 'Contact',
      field: 'contact',
      filter: true,
      width: 200,
    },
    {
      headerName: 'E- Mail ID',
      field: 'email_id',
      filter: true,
      width: 275,
    },
    {
      headerName: 'Last Modify',
      field: 'modify', 
      filter: true,
      width: 275,
    },
    {
      headerName: 'Assign To',
      field: 'asign_to',
      filter: true,
      width: 275,
    },
    {
      headerName: 'Assigned Expert',
      field: 'assign_expert',
      filter: true,
      width: 275,
    },
    {
      headerName: 'Status',
      field: 'status',
      filter: true,
      width: 200,
      cellRenderer: customBadgeHTML,
      cellStyle: {
        "text-align": "center"
      }
    },
    {
      headerName: 'Actions',
      field: 'actionButton',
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
        url: "reportLeadWiseBackend.php"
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
    //  filter inside status
    $("#users-list-status").on("change", function () {
      var usersListStatus = $("#users-list-status").val();
      filterData("status", usersListStatus)
    });
    //  filter inside department
    $("#users-list-department").on("change", function () {
      var usersListDepartment = $("#users-list-department").val();
      filterData("asign_to", usersListDepartment)
    });
    //  filter inside department
    $("#users-list-expert").on("change", function () {
      var usersListDepartment = $("#users-list-expert").val();
      filterData("assign_expert", usersListDepartment)
    });
    //  filter inside dedicatedManager
    $("#users-list-dedicatedManager").on("change", function () {
      var usersListDedicatedManager = $("#users-list-dedicatedManager").val();
      filterData("dedicatedManager", usersListDedicatedManager)
    });
    // filter reset
    $(".users-data-filter").click(function () {
      $('#users-list-verified').prop('selectedIndex', 0);
      $('#users-list-verified').change();
      $('#users-list-department').prop('selectedIndex', 0);
      $('#users-list-department').change();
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
