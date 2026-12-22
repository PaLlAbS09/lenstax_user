<div class="container">
    <h3>Invoice Creation</h3>

    <!-- Customer Details Section -->
    <div class="form-group">
        <label for="customerPhone">Customer Phone</label>
        <input type="text" id="customerPhone" class="form-control" placeholder="Enter Phone Number" onchange="fetchCustomerDetails()">
        <input type="text" id="customerName" class="form-control mt-2" placeholder="Customer Name" readonly>
    </div>

    <!-- Product Details Section -->
    <div class="form-group">
        <label for="selectProduct">Select Product</label>
        <select id="selectProduct" class="form-control" onchange="fetchProductDetails()">
            <option value="">Select Product</option>
        </select>
    </div>

    <div class="form-group">
        <label for="numberOfPlates">Number of Units</label>
        <input type="number" id="numberOfPlates" class="form-control" placeholder="Enter Number of Units" min="1" onchange="calculateInvoiceAmount()">
    </div>

    <div class="form-group">
        <label for="discountPercent">Discount (%)</label>
        <input type="number" id="discountPercent" class="form-control" placeholder="Enter Discount Percentage" min="0" max="100" step="1" onchange="calculateInvoiceAmount()">
    </div>

    <div class="form-group">
        <label for="productPrice">Product Price (per unit)</label>
        <input type="text" id="productPrice" class="form-control" readonly>
    </div>

    <div class="form-group">
        <label for="finalPrice">Final Price</label>
        <input type="text" id="finalPrice" class="form-control" readonly>
    </div>

    <button class="btn btn-primary" onclick="addInvoiceRow()">Add to Invoice</button>

    <!-- Invoice Table -->
    <h4 class="mt-4">Invoice Details</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Product Name</th>
                <th>Units</th>
                <th>Price</th>
                <th>Discount (%)</th>
                <th>Final Price</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody id="invoiceTable"></tbody>
    </table>

    <button class="btn btn-success" onclick="finalizeInvoice()">Submit Invoice</button>
</div>

<script>
    function fetchCustomerDetails() {
        const customerPhone = document.getElementById("customerPhone").value;
        $.post("makeInvoiceBackend3.php", { role: "fetchCustomer", customerPhone }, function (response) {
            const data = JSON.parse(response);
            document.getElementById("customerName").value = data.customerName || "Customer Not Found";
        });
    }

    function fetchProductDetails() {
        const selectProduct = document.getElementById("selectProduct").value;
        $.post("productManagementBackend3.php", { role: "getProductDetails", selectProduct }, function (response) {
            const [productName, productPrice] = response.split("|");
            document.getElementById("productPrice").value = productPrice;
        });
    }

    function calculateInvoiceAmount() {
        const productPrice = parseFloat(document.getElementById("productPrice").value) || 0;
        const numberOfPlates = parseInt(document.getElementById("numberOfPlates").value) || 0;
        const discountPercent = parseInt(document.getElementById("discountPercent").value) || 0;

        const totalPrice = productPrice * numberOfPlates;
        const discountAmount = (totalPrice * discountPercent) / 100;
        const finalPrice = totalPrice - discountAmount;

        document.getElementById("finalPrice").value = finalPrice.toFixed(2);
    }

    function addInvoiceRow() {
        const productName = $("#selectProduct option:selected").text();
        const numberOfPlates = $("#numberOfPlates").val();
        const productPrice = $("#productPrice").val();
        const discountPercent = $("#discountPercent").val();
        const finalPrice = $("#finalPrice").val();

        if (productName && numberOfPlates && finalPrice) {
            const row = `<tr>
                            <td>${productName}</td>
                            <td>${numberOfPlates}</td>
                            <td>${productPrice}</td>
                            <td>${discountPercent}</td>
                            <td>${finalPrice}</td>
                            <td><button class='btn btn-danger btn-sm' onclick='removeRow(this)'>Remove</button></td>
                         </tr>`;
            $("#invoiceTable").append(row);
        }
    }

    function removeRow(button) {
        $(button).closest("tr").remove();
    }

    function finalizeInvoice() {
        const invoiceData = [];
        $("#invoiceTable tr").each(function () {
            const productName = $(this).find("td:eq(0)").text();
            const numberOfPlates = $(this).find("td:eq(1)").text();
            const productPrice = $(this).find("td:eq(2)").text();
            const discountPercent = $(this).find("td:eq(3)").text();
            const finalPrice = $(this).find("td:eq(4)").text();

            invoiceData.push({ productName, numberOfPlates, productPrice, discountPercent, finalPrice });
        });

        $.post("makeInvoiceBackend3.php", { role: "finalizeInvoice", invoiceData: JSON.stringify(invoiceData) }, function (response) {
            alert(response.trim() === "1" ? "Invoice Submitted Successfully" : "Error Submitting Invoice");
        });
    }
</script>
