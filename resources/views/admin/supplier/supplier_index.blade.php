@extends('layouts.app')

@section('title', 'Supplier Management')

@section('content')
<div class="row">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 text-primary fw-bold">Supplier Management</h1>
        <div>
            <!-- Button trigger Add Supplier Modal -->
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSupplierModal">
                <i class="bi bi-plus-circle me-2"></i>Add New Supplier
            </button>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm h-100 bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title mb-1">Total Suppliers</h5>
                        <h2 class="mb-0 fw-bold">8</h2>
                    </div>
                    <i class="bi bi-people fs-1 opacity-75"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Suppliers Table -->
    <div class="col-12">
        <div class="card shadow">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover" id="supplierTable">
                        <thead class="table-light">
                            <tr>
                                <th>Supplier ID</th>
                                <th>Supplier Name</th>
                                <th>Contact Person</th>
                                <th>Email</th>
                                <th>Contact Number</th>
                                <th>Address</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr data-bs-toggle="modal" data-bs-target="#supplierModal"
                                data-id="SUP-001"
                                data-name="ABC Supplier"
                                data-contact="John Doe"
                                data-email="john@abc.com"
                                data-number="09123456789"
                                data-address="123 Main St, City"
                                data-status="Active">
                                <td>SUP-001</td>
                                <td>ABC Supplier</td>
                                <td>John Doe</td>
                                <td>john@abc.com</td>
                                <td>09123456789</td>
                                <td>123 Main St, City</td>
                                <td><span class="badge bg-success">Active</span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                            <tr data-bs-toggle="modal" data-bs-target="#supplierModal"
                                data-id="SUP-002"
                                data-name="XYZ Supplier"
                                data-contact="Jane Smith"
                                data-email="jane@xyz.com"
                                data-number="09987654321"
                                data-address="456 Second St, City"
                                data-status="Inactive">
                                <td>SUP-002</td>
                                <td>XYZ Supplier</td>
                                <td>Jane Smith</td>
                                <td>jane@xyz.com</td>
                                <td>09987654321</td>
                                <td>456 Second St, City</td>
                                <td><span class="badge bg-danger">Inactive</span></td>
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

<!-- Supplier Detail Modal -->
<div class="modal fade" id="supplierModal" tabindex="-1" aria-labelledby="supplierModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg rounded-4 border-0">
            <div class="modal-header bg-primary text-white rounded-top-4">
                <h5 class="modal-title" id="supplierModalLabel">Supplier Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 shadow-sm bg-light">
                            <strong>Supplier ID</strong>
                            <p class="mb-0" id="modalSupplierId"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 shadow-sm bg-light">
                            <strong>Supplier Name</strong>
                            <p class="mb-0" id="modalSupplierName"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 shadow-sm bg-light">
                            <strong>Contact Person</strong>
                            <p class="mb-0" id="modalSupplierContact"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 shadow-sm bg-light">
                            <strong>Email</strong>
                            <p class="mb-0" id="modalSupplierEmail"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 shadow-sm bg-light">
                            <strong>Contact Number</strong>
                            <p class="mb-0" id="modalSupplierNumber"></p>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="p-3 border rounded-3 shadow-sm bg-light">
                            <strong>Address</strong>
                            <p class="mb-0" id="modalSupplierAddress"></p>
                        </div>
                    </div>
                    <div class="col-12 text-center">
                        <span id="modalSupplierStatus" class="badge fs-6 mt-2"></span>
                    </div>
                </div>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-outline-secondary rounded-3 shadow-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Add Supplier Modal (existing) -->
<div class="modal fade" id="addSupplierModal" tabindex="-1" aria-labelledby="addSupplierModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg rounded-4 border-0">
            <form>
                <div class="modal-header bg-primary text-white rounded-top-4">
                    <h5 class="modal-title" id="addSupplierModalLabel">Add New Supplier</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="supplierName" class="form-label fw-semibold">Supplier Name</label>
                            <input type="text" class="form-control form-control-lg" id="supplierName" name="supplier_name" placeholder="Enter supplier name" required>
                        </div>
                        <div class="col-md-6">
                            <label for="contactPerson" class="form-label fw-semibold">Contact Person</label>
                            <input type="text" class="form-control form-control-lg" id="contactPerson" name="contact_person" placeholder="Enter contact person" required>
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label fw-semibold">Email</label>
                            <input type="email" class="form-control form-control-lg" id="email" name="email" placeholder="Enter email" required>
                        </div>
                        <div class="col-md-6">
                            <label for="contactNumber" class="form-label fw-semibold">Contact Number</label>
                            <input type="text" class="form-control form-control-lg" id="contactNumber" name="contact_number" placeholder="Enter contact number" required>
                        </div>
                        <div class="col-12">
                            <label for="address" class="form-label fw-semibold">Address</label>
                            <textarea class="form-control form-control-lg" id="address" name="address" rows="2" placeholder="Enter supplier address" required></textarea>
                        </div>
                        <div class="col-md-6">
                            <label for="supplierStatus" class="form-label fw-semibold">Status</label>
                            <select class="form-select form-select-lg" id="supplierStatus" name="status" required>
                                <option value="active" selected>Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-between p-3">
                    <button type="button" class="btn btn-outline-secondary rounded-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-3 shadow-sm">Add Supplier</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    var supplierModal = document.getElementById('supplierModal');
    supplierModal.addEventListener('show.bs.modal', function (event) {
        var row = event.relatedTarget;

        document.getElementById('modalSupplierId').textContent = row.dataset.id;
        document.getElementById('modalSupplierName').textContent = row.dataset.name;
        document.getElementById('modalSupplierContact').textContent = row.dataset.contact;
        document.getElementById('modalSupplierEmail').textContent = row.dataset.email;
        document.getElementById('modalSupplierNumber').textContent = row.dataset.number;
        document.getElementById('modalSupplierAddress').textContent = row.dataset.address;

        var statusBadge = document.getElementById('modalSupplierStatus');
        statusBadge.textContent = row.dataset.status;
        if(row.dataset.status.toLowerCase() === 'active'){
            statusBadge.className = 'badge bg-success fs-6 mt-2';
        } else {
            statusBadge.className = 'badge bg-danger fs-6 mt-2';
        }
    });
</script>
@endsection