@extends('layouts.app')

@section('title', 'Category Management')

@section('content')
<div class="row">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 text-primary fw-bold">Category Management</h1>
        <div>
            <!-- Button trigger Add Modal -->
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                <i class="bi bi-plus-circle me-2"></i>Add New Category
            </button>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);">
            <div class="card-body text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title mb-1">Total Categories</h5>
                        <h2 class="mb-0 fw-bold">5</h2>
                    </div>
                    <i class="bi bi-list-ul fs-1 opacity-75"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Categories Table -->
    <div class="col-12">
        <div class="card shadow">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover" id="categoryTable">
                        <thead class="table-light">
                            <tr>
                                <th>Category ID</th>
                                <th>Category Name</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr data-bs-toggle="modal" data-bs-target="#categoryModal"
                                data-id="1"
                                data-name="Electronics"
                                data-description="Devices like phones, laptops, and gadgets"
                                data-status="Active">
                                <td>1</td>
                                <td>Electronics</td>
                                <td>Devices like phones, laptops, and gadgets</td>
                                <td><span class="badge bg-success">Active</span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editCategoryModal">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                            <tr data-bs-toggle="modal" data-bs-target="#categoryModal"
                                data-id="2"
                                data-name="Books"
                                data-description="All kinds of books and literature"
                                data-status="Active">
                                <td>2</td>
                                <td>Books</td>
                                <td>All kinds of books and literature</td>
                                <td><span class="badge bg-success">Active</span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editCategoryModal">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                            <tr data-bs-toggle="modal" data-bs-target="#categoryModal"
                                data-id="3"
                                data-name="Clothing"
                                data-description="Men's and women's apparel"
                                data-status="Inactive">
                                <td>3</td>
                                <td>Clothing</td>
                                <td>Men's and women's apparel</td>
                                <td><span class="badge bg-danger">Inactive</span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editCategoryModal">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                            <tr data-bs-toggle="modal" data-bs-target="#categoryModal"
                                data-id="4"
                                data-name="Furniture"
                                data-description="Home and office furniture items"
                                data-status="Active">
                                <td>4</td>
                                <td>Furniture</td>
                                <td>Home and office furniture items</td>
                                <td><span class="badge bg-success">Active</span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editCategoryModal">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                            <tr data-bs-toggle="modal" data-bs-target="#categoryModal"
                                data-id="5"
                                data-name="Sports"
                                data-description="Sporting goods and equipment"
                                data-status="Inactive">
                                <td>5</td>
                                <td>Sports</td>
                                <td>Sporting goods and equipment</td>
                                <td><span class="badge bg-danger">Inactive</span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editCategoryModal">
                                        <i class="bi bi-pencil"></i>
                                    </button>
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
                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                            <li class="page-item"><a class="page-link" href="#">Next</a></li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Category Detail Modal -->
<div class="modal fade" id="categoryModal" tabindex="-1" aria-labelledby="categoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg rounded-4 border-0">
            <div class="modal-header bg-primary text-white rounded-top-4">
                <h5 class="modal-title" id="categoryModalLabel">Category Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 shadow-sm bg-light">
                            <strong>Category ID</strong>
                            <p class="mb-0" id="modalCategoryId"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 shadow-sm bg-light">
                            <strong>Category Name</strong>
                            <p class="mb-0" id="modalCategoryName"></p>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="p-3 border rounded-3 shadow-sm bg-light">
                            <strong>Description</strong>
                            <p class="mb-0" id="modalCategoryDescription"></p>
                        </div>
                    </div>
                    <div class="col-12 text-center">
                        <div class="p-3 border rounded-3 shadow-sm bg-light">
                            <strong>Status</strong>
                            <span id="modalCategoryStatus" class="badge fs-6 mt-2"></span>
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

<!-- Add Category Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg rounded-4 border-0">
            <form>
                <div class="modal-header bg-primary text-white rounded-top-4">
                    <h5 class="modal-title" id="addCategoryModalLabel">Add New Category</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="categoryName" class="form-label fw-semibold">Category Name</label>
                        <input type="text" class="form-control form-control-lg" id="categoryName" name="name" placeholder="Enter category name" required>
                    </div>
                    <div class="mb-3">
                        <label for="categoryDescription" class="form-label fw-semibold">Description</label>
                        <textarea class="form-control form-control-lg" id="categoryDescription" name="description" rows="4" placeholder="Enter a brief description" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="categoryStatus" class="form-label fw-semibold">Status</label>
                        <select class="form-select form-select-lg" id="categoryStatus" name="status" required>
                            <option value="active" selected>Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer justify-content-between p-3">
                    <button type="button" class="btn btn-outline-secondary rounded-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-3 shadow-sm">Save Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Category Modal -->
<div class="modal fade" id="editCategoryModal" tabindex="-1" aria-labelledby="editCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg rounded-4 border-0">
            <form>
                <div class="modal-header bg-warning text-dark rounded-top-4">
                    <h5 class="modal-title" id="editCategoryModalLabel">Edit Category</h5>
                    <button type="button" class="btn-close btn-close-dark" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="editCategoryName" class="form-label fw-semibold">Category Name</label>
                        <input type="text" class="form-control form-control-lg" id="editCategoryName" name="name" value="Electronics" required>
                    </div>
                    <div class="mb-3">
                        <label for="editCategoryDescription" class="form-label fw-semibold">Description</label>
                        <textarea class="form-control form-control-lg" id="editCategoryDescription" name="description" rows="4" required>Devices and gadgets including phones, laptops, and accessories.</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="editCategoryStatus" class="form-label fw-semibold">Status</label>
                        <select class="form-select form-select-lg" id="editCategoryStatus" name="status" required>
                            <option value="active" selected>Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer justify-content-between p-3">
                    <button type="button" class="btn btn-outline-secondary rounded-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning rounded-3 shadow-sm">Update Category</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    var categoryModal = document.getElementById('categoryModal');
    categoryModal.addEventListener('show.bs.modal', function (event) {
        var row = event.relatedTarget;

        document.getElementById('modalCategoryId').textContent = row.dataset.id;
        document.getElementById('modalCategoryName').textContent = row.dataset.name;
        document.getElementById('modalCategoryDescription').textContent = row.dataset.description;

        var statusBadge = document.getElementById('modalCategoryStatus');
        statusBadge.textContent = row.dataset.status;
        if(row.dataset.status.toLowerCase() === 'active'){
            statusBadge.className = 'badge bg-success fs-6 mt-2';
        } else {
            statusBadge.className = 'badge bg-danger fs-6 mt-2';
        }
    });
</script>
@endsection