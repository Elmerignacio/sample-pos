@extends('layouts.app')

@section('title', 'Stock Transactions')

@section('content')
<div class="row">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 text-primary fw-bold">Stock Transaction Management</h1>
        <div>
            <!-- Button trigger Add Transaction Modal -->
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTransactionModal">
                <i class="bi bi-plus-circle me-2"></i>Add Transaction
            </button>
        </div>
    </div>

    <!-- Filter by Month -->
    <div class="col-12 mb-3">
        <form id="filterForm" class="d-flex gap-2 align-items-center">
            <label for="monthFilter" class="fw-semibold mb-0">Filter by Month:</label>
            <input type="month" id="monthFilter" class="form-control w-auto">
            <button type="button" id="resetFilter" class="btn btn-outline-secondary">Reset</button>
        </form>
    </div>

    <!-- Summary Cards -->
    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm h-100 bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title mb-1">Total Transactions</h5>
                        <h2 class="mb-0 fw-bold" id="totalTransactions">0</h2>
                    </div>
                    <i class="bi bi-arrow-repeat fs-1 opacity-75"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Transactions Table -->
    <div class="col-12">
        <div class="card shadow">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover" id="transactionTable">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Stock ID</th>
                                <th>Employee</th>
                                <th>Item</th>
                                <th>Type</th>
                                <th>Quantity</th>
                                <th>Transaction Date</th>
                                <th>Remarks</th>
                                <th>Current Stock</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Example Data, dynamically populate from DB -->
                            @php
                                $transactions = [
                                    ['id'=>1,'stock_id'=>'STK-001','employee'=>'Elmer','item'=>'Coffee Beans','type'=>'in','quantity'=>50,'date'=>'2026-02-05','remarks'=>'Initial stock'],
                                    ['id'=>2,'stock_id'=>'STK-001','employee'=>'Maria','item'=>'Coffee Beans','type'=>'out','quantity'=>5,'date'=>'2026-02-10','remarks'=>'Used in cafe'],
                                    ['id'=>3,'stock_id'=>'STK-001','employee'=>'Elmer','item'=>'Coffee Beans','type'=>'in','quantity'=>20,'date'=>'2026-03-02','remarks'=>'Restock'],
                                    ['id'=>4,'stock_id'=>'STK-001','employee'=>'Maria','item'=>'Coffee Beans','type'=>'out','quantity'=>10,'date'=>'2026-03-15','remarks'=>'Used in cafe'],
                                ];
                                $stockTotals = [];
                            @endphp
                            @foreach($transactions as $t)
                                @php
                                    $itemKey = $t['item'];
                                    if(!isset($stockTotals[$itemKey])) $stockTotals[$itemKey] = 0;
                                    if($t['type'] === 'in') $stockTotals[$itemKey] += $t['quantity'];
                                    else $stockTotals[$itemKey] -= $t['quantity'];
                                @endphp
                                <tr data-date="{{ $t['date'] }}">
                                    <td>{{ $t['id'] }}</td>
                                    <td>{{ $t['stock_id'] }}</td>
                                    <td>{{ $t['employee'] }}</td>
                                    <td>{{ $t['item'] }}</td>
                                    <td>{{ ucfirst($t['type']) }}</td>
                                    <td>{{ $t['quantity'] }}</td>
                                    <td>{{ $t['date'] }}</td>
                                    <td>{{ $t['remarks'] }}</td>
                                    <td>{{ $stockTotals[$itemKey] }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="5" class="text-end">Monthly Totals:</th>
                                <th id="monthlyIn">0</th>
                                <th id="monthlyOut">0</th>
                                <th colspan="3"></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Transaction Modal -->
<div class="modal fade" id="addTransactionModal" tabindex="-1" aria-labelledby="addTransactionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg rounded-4 border-0">
            <form id="addTransactionForm">
                <div class="modal-header bg-primary text-white rounded-top-4">
                    <h5 class="modal-title" id="addTransactionModalLabel">Add Stock Transaction</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="stockId" class="form-label fw-semibold">Stock ID</label>
                            <input type="text" class="form-control form-control-lg" id="stockId" name="stock_id" required>
                        </div>
                        <div class="col-md-6">
                            <label for="employeeId" class="form-label fw-semibold">Employee</label>
                            <input type="text" class="form-control form-control-lg" id="employeeId" name="employee_id" required>
                        </div>
                        <div class="col-md-6">
                            <label for="itemId" class="form-label fw-semibold">Item</label>
                            <input type="text" class="form-control form-control-lg" id="itemId" name="item_id" required>
                        </div>
                        <div class="col-md-6">
                            <label for="transactionType" class="form-label fw-semibold">Type</label>
                            <select class="form-select form-select-lg" id="transactionType" name="type" required>
                                <option value="in">Stock In</option>
                                <option value="out">Stock Out</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="quantity" class="form-label fw-semibold">Quantity</label>
                            <input type="number" class="form-control form-control-lg" id="quantity" name="quantity" required>
                        </div>
                        <div class="col-md-6">
                            <label for="transactionDate" class="form-label fw-semibold">Transaction Date</label>
                            <input type="date" class="form-control form-control-lg" id="transactionDate" name="transaction_date" required>
                        </div>
                        <div class="col-12">
                            <label for="remarks" class="form-label fw-semibold">Remarks</label>
                            <textarea class="form-control form-control-lg" id="remarks" name="remarks" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-between p-3">
                    <button type="button" class="btn btn-outline-secondary rounded-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-3 shadow-sm">Add Transaction</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const filterInput = document.getElementById('monthFilter');
    const table = document.getElementById('transactionTable').getElementsByTagName('tbody')[0];
    const monthlyIn = document.getElementById('monthlyIn');
    const monthlyOut = document.getElementById('monthlyOut');

    function updateMonthlyTotals(filteredRows){
        let inTotal = 0;
        let outTotal = 0;
        filteredRows.forEach(row => {
            const type = row.cells[4].textContent.toLowerCase();
            const qty = parseInt(row.cells[5].textContent);
            if(type === 'in') inTotal += qty;
            if(type === 'out') outTotal += qty;
        });
        monthlyIn.textContent = inTotal;
        monthlyOut.textContent = outTotal;
    }

    filterInput.addEventListener('change', () => {
        const month = filterInput.value; // format: yyyy-mm
        const rows = Array.from(table.rows);
        const filteredRows = rows.filter(row => row.dataset.date.startsWith(month));
        rows.forEach(row => row.style.display = filteredRows.includes(row) ? '' : 'none');
        updateMonthlyTotals(filteredRows);
    });

    document.getElementById('resetFilter').addEventListener('click', () => {
        filterInput.value = '';
        Array.from(table.rows).forEach(row => row.style.display = '');
        updateMonthlyTotals(Array.from(table.rows));
    });

    // Initialize totals
    updateMonthlyTotals(Array.from(table.rows));
</script>
@endsection