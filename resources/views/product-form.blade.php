<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="text-center mb-4 fw-bold">Product Entry Form</h2>

    <!-- Product Form -->
    <div class="card shadow-sm mb-5">
        <div class="card-body">
            <form id="productForm">
                @csrf
                <input type="hidden" id="editId">

                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text" id="product_name" name="product_name" class="form-control" placeholder="Enter product name" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Quantity in Stock</label>
                    <input type="number" id="quantity" name="quantity" class="form-control" placeholder="Enter quantity" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Price per Item</label>
                    <input type="number" id="price" name="price" step="0.01" class="form-control" placeholder="Enter price" required>
                </div>

                <button type="submit" class="btn btn-primary w-100" id="saveBtn">Add Product</button>
            </form>
        </div>
    </div>

    <!-- Product List -->
    <h4 class="fw-semibold">Product List</h4>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <input type="text" id="searchBox" class="form-control w-50" placeholder="Search by product name...">
        <select id="sortOption" class="form-select w-25">
            <option value="">Sort By</option>
            <option value="quantity">Quantity</option>
            <option value="price">Price</option>
            <option value="total_value">Total Value</option>
        </select>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-hover table-bordered text-center align-middle" id="productTable">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Product Name</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Datetime Submitted</th>
                        <th>Total Value</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="productTableBody"></tbody>
                <tfoot>
                    <tr class="fw-bold table-light">
                        <td colspan="5" class="text-end">Grand Total:</td>
                        <td id="grandTotal">0.00</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<!-- Axios -->
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    axios.defaults.headers.common["X-CSRF-TOKEN"] =
        document.querySelector('meta[name="csrf-token"]').getAttribute("content");

    const form = document.getElementById("productForm");
    const saveBtn = document.getElementById("saveBtn");
    const editId = document.getElementById("editId");

    // Load initial products
    loadProducts();

    form.addEventListener("submit", function (e) {
        e.preventDefault();

        let data = {
            product_name: document.getElementById("product_name").value,
            quantity: document.getElementById("quantity").value,
            price: document.getElementById("price").value,
        };

        // ADD
        if (!editId.value) {
            axios.post("/products", data)
                .then(response => {
                    loadProducts();
                    form.reset();
                })
                .catch(err => console.error(err));
        }
        // UPDATE
        else {
            axios.put(`/products/${editId.value}`, data)
                .then(() => {
                    loadProducts();
                    form.reset();
                    editId.value = "";
                    saveBtn.innerText = "Add Product";
                });
        }
    });

    // Load products
    function loadProducts() {
        axios.get("/products").then(response => {
            const products = response.data;
            const tbody = document.getElementById("productTableBody");
            tbody.innerHTML = "";
            let grandTotal = 0;

            products.forEach((p, i) => {
                grandTotal += parseFloat(p.total_value);
                const row = `
                    <tr>
                        <td>${i + 1}</td>
                        <td>${p.name}</td>
                        <td>${p.quantity}</td>
                        <td>${p.price}</td>
                        <td>${p.datetime}</td>
                        <td>${p.total_value.toFixed(2)}</td>
                        <td>
                            <button class="btn btn-warning btn-sm me-2" onclick="editProduct(${p.id})">Edit</button>
                            <button class="btn btn-danger btn-sm" onclick="deleteProduct(${p.id})">Delete</button>
                        </td>
                    </tr>`;
                tbody.insertAdjacentHTML("beforeend", row);
            });

            document.getElementById("grandTotal").innerText = grandTotal.toFixed(2);
        });
    }

    // Edit product
    window.editProduct = function (id) {
        axios.get(`/products/${id}/edit`)
            .then(response => {
                const p = response.data;
                document.getElementById("product_name").value = p.name;
                document.getElementById("quantity").value = p.quantity;
                document.getElementById("price").value = p.price;
                editId.value = id;
                saveBtn.innerText = "Update Product";
            });
    };

    // Delete product
    window.deleteProduct = function (id) {
        if (confirm("Delete this product?")) {
            axios.delete(`/products/${id}`).then(() => loadProducts());
        }
    };

    // Search
    document.getElementById("searchBox").addEventListener("input", function () {
        const search = this.value.toLowerCase();
        axios.get("/products").then(response => {
            const filtered = response.data.filter(p => p.name.toLowerCase().includes(search));
            renderFiltered(filtered);
        });
    });

    // Sort
    document.getElementById("sortOption").addEventListener("change", function () {
        const sortBy = this.value;
        axios.get("/products").then(response => {
            let sorted = [...response.data];
            if (sortBy) sorted.sort((a, b) => a[sortBy] - b[sortBy]);
            renderFiltered(sorted);
        });
    });

    function renderFiltered(products) {
        const tbody = document.getElementById("productTableBody");
        tbody.innerHTML = "";
        let grandTotal = 0;

        products.forEach((p, i) => {
            grandTotal += parseFloat(p.total_value);
            const row = `
                <tr>
                    <td>${i + 1}</td>
                    <td>${p.name}</td>
                    <td>${p.quantity}</td>
                    <td>${p.price}</td>
                    <td>${p.datetime}</td>
                    <td>${p.total_value.toFixed(2)}</td>
                    <td>
                        <button class="btn btn-warning btn-sm me-2" onclick="editProduct(${p.id})">Edit</button>
                        <button class="btn btn-danger btn-sm" onclick="deleteProduct(${p.id})">Delete</button>
                    </td>
                </tr>`;
            tbody.insertAdjacentHTML("beforeend", row);
        });

        document.getElementById("grandTotal").innerText = grandTotal.toFixed(2);
    }
});
</script>

</body>
</html>
