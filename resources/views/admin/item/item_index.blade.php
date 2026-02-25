@extends('layouts.app')

@section('title', 'Item Management')

@section('content')
<div class="row">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 text-primary fw-bold">Item Management</h1>
        <div>
            <!-- Button trigger Add Item Modal -->
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addItemModal">
                <i class="bi bi-plus-circle me-2"></i>Add New Item
            </button>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm h-100 bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title mb-1">Total Items</h5>
                        <h2 class="mb-0 fw-bold">12</h2>
                    </div>
                    <i class="bi bi-box-seam fs-1 opacity-75"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Items Table -->
    <div class="col-12">
        <div class="card shadow">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover" id="itemTable">
                        <thead class="table-light">
                            <tr>
                                <th>Item ID</th>
                                <th>Category</th>
                                <th>Supplier</th>
                                <th>Item Name</th>
                                <th>Barcode</th>
                                <th>Quantity</th>
                                <th>Images</th>
                                <th>Unit</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr data-bs-toggle="modal" data-bs-target="#itemModal"
                                data-id="ITM-001"
                                data-category="Electronics"
                                data-supplier="ABC Supplier"
                                data-name="Smartphone"
                                data-barcode="123456789012"
                                data-quantity="15"
                                data-unit="pcs"
                                data-status="Available"
                                data-images="https://via.placeholder.com/80">
                                <td>ITM-001</td>
                                <td>Electronics</td>
                                <td>ABC Supplier</td>
                                <td>Smartphone</td>
                                <td>123456789012</td>
                                <td>15</td>
                                <td><img src="https://via.placeholder.com/50" class="img-thumbnail" alt="Smartphone"></td>
                                <td>pcs</td>
                                <td><span class="badge bg-success">Available</span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                            <tr data-bs-toggle="modal" data-bs-target="#itemModal"
                                data-id="ITM-002"
                                data-category="Books"
                                data-supplier="XYZ Supplier"
                                data-name="Programming Book"
                                data-barcode="987654321098"
                                data-quantity="0"
                                data-unit="pcs"
                                data-status="Out of Stock"
                                data-images="https://via.placeholder.com/80">
                                <td>ITM-002</td>
                                <td>Books</td>
                                <td>XYZ Supplier</td>
                                <td>Programming Book</td>
                                <td>987654321098</td>
                                <td>0</td>
                                <td><img src="https://via.placeholder.com/50" class="img-thumbnail" alt="Book"></td>
                                <td>pcs</td>
                                <td><span class="badge bg-danger">Out of Stock</span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-end mt-3">
                    <nav>
                        <ul class="pagination pagination-sm mb-0">
                            <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                            <li class="page-item"><a class="page-link" href="#">Next</a></li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Item Detail Modal -->
<div class="modal fade" id="itemModal" tabindex="-1" aria-labelledby="itemModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg rounded-4 border-0">
            <div class="modal-header bg-primary text-white rounded-top-4">
                <h5 class="modal-title" id="itemModalLabel">Item Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 shadow-sm bg-light">
                            <strong>Item ID</strong>
                            <p class="mb-0" id="modalItemId"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 shadow-sm bg-light">
                            <strong>Category</strong>
                            <p class="mb-0" id="modalItemCategory"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 shadow-sm bg-light">
                            <strong>Supplier</strong>
                            <p class="mb-0" id="modalItemSupplier"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 shadow-sm bg-light">
                            <strong>Item Name</strong>
                            <p class="mb-0" id="modalItemName"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 shadow-sm bg-light">
                            <strong>Barcode</strong>
                            <p class="mb-0" id="modalItemBarcode"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 shadow-sm bg-light">
                            <strong>Quantity</strong>
                            <p class="mb-0" id="modalItemQuantity"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 shadow-sm bg-light">
                            <strong>Unit</strong>
                            <p class="mb-0" id="modalItemUnit"></p>
                        </div>
                    </div>
                    <div class="col-md-6 text-center">
                        <div class="p-3 border rounded-3 shadow-sm bg-light">
                            <strong>Status</strong>
                            <span id="modalItemStatus" class="badge fs-6 mt-2"></span>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="p-3 border rounded-3 shadow-sm bg-light text-center">
                            <strong>Images</strong>
                            <div id="modalItemImages" class="d-flex flex-wrap justify-content-center gap-2 mt-2"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-outline-secondary rounded-3 shadow-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Add Item Modal -->
<div class="modal fade" id="addItemModal" tabindex="-1" aria-labelledby="addItemModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg rounded-4 border-0">
            <form>
                <div class="modal-header bg-primary text-white rounded-top-4">
                    <h5 class="modal-title" id="addItemModalLabel">Add New Item</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="itemCategory" class="form-label fw-semibold">Category</label>
                            <input type="text" class="form-control form-control-lg" id="itemCategory" name="category" placeholder="Enter category" required>
                        </div>
                        <div class="col-md-6">
                            <label for="itemSupplier" class="form-label fw-semibold">Supplier</label>
                            <input type="text" class="form-control form-control-lg" id="itemSupplier" name="supplier" placeholder="Enter supplier" required>
                        </div>
                        <div class="col-md-6">
                            <label for="itemName" class="form-label fw-semibold">Item Name</label>
                            <input type="text" class="form-control form-control-lg" id="itemName" name="item" placeholder="Enter item name" required>
                        </div>
                        <div class="col-md-6">
                            <label for="itemBarcode" class="form-label fw-semibold">Barcode</label>
                            <input type="text" class="form-control form-control-lg" id="itemBarcode" name="barcode" placeholder="Enter barcode" required>
                        </div>
                        <div class="col-md-4">
                            <label for="itemQuantity" class="form-label fw-semibold">Quantity</label>
                            <input type="number" class="form-control form-control-lg" id="itemQuantity" name="quantity" placeholder="Enter quantity" required>
                        </div>
                        <div class="col-md-4">
                            <label for="itemUnit" class="form-label fw-semibold">Unit</label>
                            <input type="text" class="form-control form-control-lg" id="itemUnit" name="unit" placeholder="pcs, kg, etc." required>
                        </div>
                        <div class="col-md-4">
                            <label for="itemStatus" class="form-label fw-semibold">Status</label>
                            <select class="form-select form-select-lg" id="itemStatus" name="status" required>
                                <option value="available" selected>Available</option>
                                <option value="out_of_stock">Out of Stock</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="itemImages" class="form-label fw-semibold">Images</label>
                            <input type="file" class="form-control form-control-lg" id="itemImages" name="images[]" multiple>
                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-between p-3">
                    <button type="button" class="btn btn-outline-secondary rounded-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-3 shadow-sm">Add Item</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    var itemModal = document.getElementById('itemModal');
    itemModal.addEventListener('show.bs.modal', function (event) {
        var row = event.relatedTarget;

        document.getElementById('modalItemId').textContent = row.dataset.id;
        document.getElementById('modalItemCategory').textContent = row.dataset.category;
        document.getElementById('modalItemSupplier').textContent = row.dataset.supplier;
        document.getElementById('modalItemName').textContent = row.dataset.name;
        document.getElementById('modalItemBarcode').textContent = row.dataset.barcode;
        document.getElementById('modalItemQuantity').textContent = row.dataset.quantity;
        document.getElementById('modalItemUnit').textContent = row.dataset.unit;

        var statusBadge = document.getElementById('modalItemStatus');
        statusBadge.textContent = row.dataset.status;
        if(row.dataset.status.toLowerCase() === 'available'){
            statusBadge.className = 'badge bg-success fs-6 mt-2';
        } else {
            statusBadge.className = 'badge bg-danger fs-6 mt-2';
        }

        // Images
        var imagesContainer = document.getElementById('modalItemImages');
        imagesContainer.innerHTML = '';
        if(row.dataset.images){
            var images = row.dataset.images.split(',');
            images.forEach(function(src){
                var img = document.createElement('img');
                img.src = src.trim();
                img.className = 'img-thumbnail';
                img.style.width = '80px';
                imagesContainer.appendChild(img);
            });
        }
    });
</script>
@endsection