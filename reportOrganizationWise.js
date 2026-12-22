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
    else if(params.value == "Active")
    {
      color = "success";
      return "<div class='badge badge-pill badge-light-" + color + "' >" + params.value + "</div>";
    }
    else if(params.value == "Inactive")
    {
      color = "danger";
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
      filter: true,
      checkboxSelection: true,
      headerCheckboxSelectionFilteredOnly: true,
      headerCheckboxSelection: true,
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
      headerName: 'Mobile Number', 
      field: 'organization_mobile_number',
      filter: true,
      width: 275,
    },
    {
      headerName: 'Alternative Mobile Number', 
      field: 'organization_whatsapp_number',
      filter: true,
      width: 275,
    },
    {
      headerName: 'Branch',
      field: 'organization_branch',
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
      headerName: 'Relationship Manager',
      field: 'relationship_manager',
      filter: true,
      width: 275,
    },
    {
      headerName: 'Address',
      field: 'organization_address',
      filter: true,
      width: 300,
    },
    {
      headerName: 'Vill/Town',
      field: 'organization_vill_town',
      filter: true,
      width: 300,
    },
    {
      headerName: 'District',
      field: 'organization_district',
      filter: true,
      width: 275,
    },
    {
      headerName: 'State',
      field: 'organization_state',
      filter: true,
      width: 275,
    },
    {
      headerName: 'CIN',
      field: 'organization_cin',
      filter: true,
      width: 200,
    },
    {
      headerName: 'GST',
      field: 'organization_gst',
      filter: true,
      width: 200,
    },
    {
      headerName: 'PAN',
      field: 'organization_pan',
      filter: true,
      width: 200,
    },
    {
      headerName: 'TAN',
      field: 'organization_tan',
      filter: true,
      width: 200,
    },
    {
      headerName: 'PFR',
      field: 'organization_pfr',
      filter: true,
      width: 200,
    },
    {
      headerName: 'ESIC',
      field: 'organization_esicr',
      filter: true,
      width: 200,
    },
    {
      headerName: 'PTAX',
      field: 'organization_ptax',
      filter: true,
      width: 200,
    },
    {
      headerName: 'Type',
      field: 'organization_type',
      filter: true,
      width: 200,
    },
    {
      headerName: 'Nature',
      field: 'organization_nature',
      filter: true,
      width: 200,
    },
    {
      headerName: 'Group',
      field: 'organization_group',
      filter: true,
      width: 200,
    },
    {
      headerName: 'GST Type',
      field: 'organization_gst_type',
      filter: true,
      width: 200,
    },
    {
      headerName: 'Audited',
      field: 'is_gst_audited',
      filter: true,
      width: 170,
      cellRenderer: customBadgeHTML,
      cellStyle: {
        "text-align": "center"
      }
    },
    {
      headerName: 'Positivity',
      field: 'based_on_positivity',
      filter: true,
      width: 250,
    },
    {
      headerName: 'Lead Status',
      field: 'based_on_lead',
      filter: true,
      width: 250,
    },
    {
      headerName: 'Status',
      field: 'status',
      filter: true,
      width: 170,
      cellRenderer: customBadgeHTML,
      cellStyle: {
        "text-align": "center"
      }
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
        url: "reportOrganizationWiseBackend"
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
      $(".filter-btn").text("1 - " + $this.text() + " of 100");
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
    $("#organizationType").on("change", function () {
      var usersListRole = $("#organizationType").val();
      filterData("organization_type", usersListRole)
    });
    //  filter inside verified
    $("#natureBusiness").on("change", function () {
      var usersListVerified = $("#natureBusiness").val();
      filterData("organization_nature", usersListVerified)
    });
    //  filter inside status
    $("#auditStatus").on("change", function () {
      var usersListStatus = $("#auditStatus").val();
      filterData("is_gst_audited", usersListStatus)
    });
    //  filter inside department
    $("#gstType").on("change", function () {
      var usersListDepartment = $("#gstType").val();
      filterData("organization_gst_type", usersListDepartment)
    });
    //  filter inside department
    $("#positivityType").on("change", function () {
      var usersListDepartment = $("#positivityType").val();
      filterData("based_on_positivity", usersListDepartment)
    });
    //  filter inside department
    $("#leadSource").on("change", function () {
      var usersListDepartment = $("#leadSource").val();
      filterData("based_on_lead", usersListDepartment)
    });
    //  filter inside department
    $("#district").on("change", function () {
      var usersListDepartment = $("#district").val();
      filterData("organization_district", usersListDepartment)
    });
    //  filter inside branchName
    $("#users-list-branchName").on("change", function () {
      var usersListBranchId = $("#users-list-branchName").val();
      filterData("organization_branch", usersListBranchId)
    });
    //  filter inside dedicatedManager
    $("#users-list-dedicatedManager").on("change", function () {
      var usersListDedicatedManager = $("#users-list-dedicatedManager").val();
      filterData("dedicated_manager", usersListDedicatedManager)
    });
    //  filter inside relationshipManager
    $("#users-list-relationshipManager").on("change", function () {
      var usersListRelationshipManager = $("#users-list-relationshipManager").val();
      filterData("relationship_manager", usersListRelationshipManager)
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
      $('#users-list-relationshipManager').prop('selectedIndex', 0);
      $('#users-list-relationshipManager').change();
      $('#users-list-branchName').prop('selectedIndex', 0);
      $('#users-list-branchName').change();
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