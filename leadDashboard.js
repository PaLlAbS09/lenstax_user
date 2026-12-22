$(document).ready(function() {
  /*** COLUMN DEFINE ***/
  var columnDefs = [
    {
      headerName: "Employee Name",
      field: "user_full_name",
      editable: true,
      sortable: true,
      filter: true,
      width: 275,
      filter: true,
      checkboxSelection: true,
      /*headerCheckboxSelectionFilteredOnly: true, */
      headerCheckboxSelection: true
    },
    {
      headerName: "Pending",
      field: "Pending",
      editable: true,
      sortable: true,
      filter: true,
      width: 175
    },
    {
      headerName: "Process",
      field: "Process",
      editable: true,
      sortable: true,
      filter: true,
      width: 175
    },
    {
      headerName: "Positive",
      field: "Positive",
      editable: true,
      sortable: true,
      filter: true,
      width: 175
    },
    {
      headerName: "Wrong Lead",
      field: "WrongLead",
      editable: true,
      sortable: true,
      filter: true,
      width: 190
    },
    {
      headerName: "Negetive",
      field: "Negetive",
      editable: true,
      sortable: true,
      filter: true,
      width: 175
    },
    {
      headerName: "Proceed To Customer", 
      field: "ProceedToCustomer",
      editable: true,
      sortable: true,
      filter: true,
      width: 225
    },
    {
      headerName: "Action Taken",
      field: "ActionTaken",
      editable: true,
      sortable: true,
      filter: true,
      width: 160,
    }
  ];

  /*** GRID OPTIONS ***/
  var gridOptions = {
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

  /*** DEFINED TABLE VARIABLE ***/
  var gridTable = document.getElementById("myGrid");

  /*** GET TABLE DATA FROM URL ***/

  agGrid
    .simpleHttpRequest({ url: "leadDashboardBackend.php" })
    .then(function(data) {
      gridOptions.api.setRowData(data);
    });

  /*** FILTER TABLE ***/
  function updateSearchQuery(val) {
    gridOptions.api.setQuickFilter(val);
  }

  $(".ag-grid-filter").on("keyup", function() {
    updateSearchQuery($(this).val());
  });

  /*** CHANGE DATA PER PAGE ***/
  function changePageSize(value) {
    gridOptions.api.paginationSetPageSize(Number(value));
  }

  $(".sort-dropdown .dropdown-item").on("click", function() {
    var $this = $(this);
    changePageSize($this.text());
    $(".filter-btn").text("1 - " + $this.text() + " of 500");
  });

  /*** EXPORT AS CSV BTN ***/
  $(".ag-grid-export-btn").on("click", function(params) {
    gridOptions.api.exportDataAsCsv();
  });

  /*** INIT TABLE ***/
  new agGrid.Grid(gridTable, gridOptions);

  /*** SET OR REMOVE EMAIL AS PINNED DEPENDING ON DEVICE SIZE ***/

  if ($(window).width() < 768) {
    gridOptions.columnApi.setColumnPinned("email", null);
  } else {
    gridOptions.columnApi.setColumnPinned("email", "left");
  }
  $(window).on("resize", function() {
    if ($(window).width() < 768) {
      gridOptions.columnApi.setColumnPinned("email", null);
    } else {
      gridOptions.columnApi.setColumnPinned("email", "left");
    }
  });
});
