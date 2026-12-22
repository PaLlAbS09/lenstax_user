$(document).ready(function() { 
  var customAvatarHTML = function (params)
  {
    return "<a href='singleAgentReport?value=" + params.data.enc_agent_id + "' target='_blank'>" + params.value + "</a>";
  }
  /*** COLUMN DEFINE ***/
  var columnDefs = [
    {
      headerName: "ID",
      field: "agent_id",
      editable: true,
      sortable: true,
      filter: true,
      width: 175,
      filter: true,
      checkboxSelection: false,
      headerCheckboxSelectionFilteredOnly: false,
      headerCheckboxSelection: false
    },
    {
      headerName: "Agent Name",
      field: "agent_name",
      editable: true,
      sortable: true,
      filter: true,
      width: 275,
      cellRenderer: customAvatarHTML,
      pinned: "left"
    },
    {
      headerName: "Customer Name",
      field: "customer_name",
      editable: true,
      sortable: true,
      filter: true,
      width: 350
    },
    {
      headerName: "Organization Name",
      field: "organization_name",
      editable: true,
      sortable: true,
      filter: true,
      width: 350
    },
    {
      headerName: "Invoice Amount",
      field: "invoice_amount",
      editable: true,
      sortable: true,
      filter: true,
      width: 200
    },
    {
      headerName: 'Percent',
      field: 'commission_percent',
      filter: true,
      editable: true,
      sortable: true,
      width: 200
    },
    {
      headerName: 'Commission',
      field: 'commission_amount',
      filter: true,
      editable: true,
      sortable: true,
      width: 200
    },
    {
      headerName: 'Date',
      field: 'added_date',
      filter: true,
      editable: true,
      sortable: true,
      width: 300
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
    .simpleHttpRequest({ url: "agentWiseReportBackend.php" })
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
    gridOptions.columnApi.setColumnPinned("agent_name", null);
  } else {
    gridOptions.columnApi.setColumnPinned("agent_name", "left");
  }
  $(window).on("resize", function() {
    if ($(window).width() < 768) {
      gridOptions.columnApi.setColumnPinned("agent_name", null);
    } else {
      gridOptions.columnApi.setColumnPinned("agent_name", "left");
    }
  });
});