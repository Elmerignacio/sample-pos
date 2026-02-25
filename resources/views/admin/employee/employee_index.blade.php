@extends('layouts.app')

@section('title', 'Employee Management')

@section('content')
<div class="row">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 text-primary fw-bold">Employee Management</h1>
        <div>
            <!-- Button trigger Add Employee Modal -->
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">
                <i class="bi bi-plus-circle me-2"></i>Add New Employee
            </button>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm h-100 bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title mb-1">Total Employees</h5>
                        <h2 class="mb-0 fw-bold">10</h2>
                    </div>
                    <i class="bi bi-people fs-1 opacity-75"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Employees Table -->
    <div class="col-12">
        <div class="card shadow">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover" id="employeeTable">
                        <thead class="table-light">
                            <tr>
                                <th>Employee ID</th>
                                <th>First Name</th>
                                <th>Last Name</th>
                                <th>Contact Number</th>
                                <th>Position</th>
                                <th>Image</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr data-bs-toggle="modal" data-bs-target="#employeeModal"
                                data-id="EMP-001"
                                data-first="Elmer"
                                data-last="Ignacio A."
                                data-contact="09123456789"
                                data-position="Administrator"
                                data-image="https://via.placeholder.com/50"
                                data-status="Active">
                                <td>EMP-001</td>
                                <td>Elmer</td>
                                <td>Ignacio A.</td>
                                <td>09123456789</td>
                                <td>Administrator</td>
                                <td><img src="https://via.placeholder.com/50" class="rounded-circle" alt="Employee Image"></td>
                                <td><span class="badge bg-success">Active</span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                            <tr data-bs-toggle="modal" data-bs-target="#employeeModal"
                                data-id="EMP-002"
                                data-first="Maria"
                                data-last="Del Rosario B."
                                data-contact="09987654321"
                                data-position="Staff"
                                data-image="https://via.placeholder.com/50"
                                data-status="Active">
                                <td>EMP-002</td>
                                <td>Maria</td>
                                <td>Del Rosario B.</td>
                                <td>09987654321</td>
                                <td>Staff</td>
                                <td><img src="https://via.placeholder.com/50" class="rounded-circle" alt="Employee Image"></td>
                                <td><span class="badge bg-success">Active</span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                            <!-- More rows -->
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

<!-- Employee Detail Modal -->
<div class="modal fade" id="employeeModal" tabindex="-1" aria-labelledby="employeeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg rounded-4 border-0">
            <div class="modal-header bg-primary text-white rounded-top-4">
                <h5 class="modal-title" id="employeeModalLabel">Employee Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 shadow-sm bg-light">
                            <strong>Employee ID</strong>
                            <p class="mb-0" id="modalEmployeeId"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 shadow-sm bg-light">
                            <strong>Full Name</strong>
                            <p class="mb-0" id="modalEmployeeName"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 shadow-sm bg-light">
                            <strong>Contact Number</strong>
                            <p class="mb-0" id="modalEmployeeContact"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 shadow-sm bg-light">
                            <strong>Position</strong>
                            <p class="mb-0" id="modalEmployeePosition"></p>
                        </div>
                    </div>
                    <div class="col-12 text-center">
                        <img id="modalEmployeeImage" src="" class="rounded-circle shadow-sm" style="width:100px; height:100px;" alt="Employee Image">
                    </div>
                    <div class="col-12 text-center">
                        <div class="p-3 border rounded-3 shadow-sm bg-light">
                            <strong>Status</strong>
                            <span id="modalEmployeeStatus" class="badge fs-6 mt-2"></span>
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

<!-- Add Employee Modal -->
<div class="modal fade" id="addEmployeeModal" tabindex="-1" aria-labelledby="addEmployeeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg rounded-4 border-0">
            <form>
                <div class="modal-header bg-primary text-white rounded-top-4">
                    <h5 class="modal-title" id="addEmployeeModalLabel">Add New Employee</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="firstName" class="form-label fw-semibold">First Name</label>
                            <input type="text" class="form-control form-control-lg" id="firstName" name="first_name" placeholder="Enter first name" required>
                        </div>
                        <div class="col-md-4">
                            <label for="lastName" class="form-label fw-semibold">Last Name</label>
                            <input type="text" class="form-control form-control-lg" id="lastName" name="last_name" placeholder="Enter last name + middle initial" required>
                        </div>
                        <div class="col-md-4">
                            <label for="contactNumber" class="form-label fw-semibold">Contact Number</label>
                            <input type="text" class="form-control form-control-lg" id="contactNumber" name="contact_number" placeholder="Enter contact number" required>
                        </div>
                        <div class="col-md-6">
                            <label for="position" class="form-label fw-semibold">Position</label>
                            <input type="text" class="form-control form-control-lg" id="position" name="position" placeholder="Enter position" required>
                        </div>
                        <div class="col-md-6">
                            <label for="imageLink" class="form-label fw-semibold">Image URL</label>
                            <input type="text" class="form-control form-control-lg" id="imageLink" name="image_link" placeholder="Enter image URL" required>
                        </div>
                        <div class="col-md-6">
                            <label for="employeeStatus" class="form-label fw-semibold">Status</label>
                            <select class="form-select form-select-lg" id="employeeStatus" name="status" required>
                                <option value="active" selected>Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-between p-3">
                    <button type="button" class="btn btn-outline-secondary rounded-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-3 shadow-sm">Add Employee</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    var employeeModal = document.getElementById('employeeModal');
    employeeModal.addEventListener('show.bs.modal', function (event) {
        var row = event.relatedTarget;

        document.getElementById('modalEmployeeId').textContent = row.dataset.id;
        document.getElementById('modalEmployeeName').textContent = row.dataset.first + ' ' + row.dataset.last;
        document.getElementById('modalEmployeeContact').textContent = row.dataset.contact;
        document.getElementById('modalEmployeePosition').textContent = row.dataset.position;
        document.getElementById('modalEmployeeImage').src = row.dataset.image;

        var statusBadge = document.getElementById('modalEmployeeStatus');
        statusBadge.textContent = row.dataset.status;
        if(row.dataset.status.toLowerCase() === 'active'){
            statusBadge.className = 'badge bg-success fs-6 mt-2';
        } else {
            statusBadge.className = 'badge bg-danger fs-6 mt-2';
        }
    });
</script>
@endsection