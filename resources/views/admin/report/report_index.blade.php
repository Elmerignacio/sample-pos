@extends('layouts.app')

@section('title', 'Stock Report - Charts')

@section('content')
<div class="row mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="h3 text-primary fw-bold">Stock Report</h1>
        <div>
            <label for="reportMonth" class="fw-semibold mb-0 me-2">Select Month:</label>
            <input type="month" id="reportMonth" class="form-control w-auto d-inline-block">
            <button type="button" id="resetReport" class="btn btn-outline-secondary ms-2">Reset</button>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card shadow mb-4">
            <div class="card-body">
                <canvas id="stockChart" height="120"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-body table-responsive">
                <table class="table table-striped table-hover" id="reportTable">
                    <thead class="table-light">
                        <tr>
                            <th>Month</th>
                            <th>Item</th>
                            <th>Stock In</th>
                            <th>Stock Out</th>
                            <th>Current Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                        $transactions = [
                            ['item'=>'Coffee Beans','type'=>'in','quantity'=>50,'date'=>'2026-02-05'],
                            ['item'=>'Coffee Beans','type'=>'out','quantity'=>5,'date'=>'2026-02-10'],
                            ['item'=>'Coffee Beans','type'=>'in','quantity'=>20,'date'=>'2026-03-02'],
                            ['item'=>'Coffee Beans','type'=>'out','quantity'=>10,'date'=>'2026-03-15'],
                            ['item'=>'Milk','type'=>'in','quantity'=>30,'date'=>'2026-02-07'],
                            ['item'=>'Milk','type'=>'out','quantity'=>10,'date'=>'2026-02-20'],
                        ];

                        $report = [];
                        $currentStock = [];
                        foreach($transactions as $t){
                            $month = date('Y-m', strtotime($t['date']));
                            $item = $t['item'];
                            if(!isset($report[$month])) $report[$month] = [];
                            if(!isset($report[$month][$item])) $report[$month][$item] = ['in'=>0,'out'=>0];
                            $report[$month][$item][$t['type']] += $t['quantity'];

                            if(!isset($currentStock[$item])) $currentStock[$item] = 0;
                            if($t['type'] === 'in') $currentStock[$item] += $t['quantity'];
                            else $currentStock[$item] -= $t['quantity'];

                            $report[$month][$item]['current'] = $currentStock[$item];
                        }
                        @endphp

                        @foreach($report as $month => $items)
                            @foreach($items as $itemName => $data)
                                <tr data-month="{{ $month }}">
                                    <td>{{ \Carbon\Carbon::parse($month.'-01')->format('M Y') }}</td>
                                    <td>{{ $itemName }}</td>
                                    <td>{{ $data['in'] }}</td>
                                    <td>{{ $data['out'] }}</td>
                                    <td>{{ $data['current'] }}</td>
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('stockChart').getContext('2d');

    function getChartData() {
        const rows = Array.from(document.querySelectorAll('#reportTable tbody tr'));
        const labels = [];
        const stockIn = [];
        const stockOut = [];
        const currentStock = [];

        rows.forEach(row => {
            if(row.style.display !== 'none'){
                labels.push(row.cells[1].textContent + ' (' + row.cells[0].textContent + ')');
                stockIn.push(parseInt(row.cells[2].textContent));
                stockOut.push(parseInt(row.cells[3].textContent));
                currentStock.push(parseInt(row.cells[4].textContent));
            }
        });

        return {labels, stockIn, stockOut, currentStock};
    }

    let chartData = getChartData();

    const stockChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: chartData.labels,
            datasets: [
                {
                    label: 'Stock In',
                    data: chartData.stockIn,
                    backgroundColor: '#2575fc'
                },
                {
                    label: 'Stock Out',
                    data: chartData.stockOut,
                    backgroundColor: '#fc5c57'
                },
                {
                    label: 'Current Stock',
                    data: chartData.currentStock,
                    backgroundColor: '#6a11cb'
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' },
                title: { display: true, text: 'Monthly Stock Report' }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });

    // Filter by month
    const reportMonth = document.getElementById('reportMonth');
    reportMonth.addEventListener('change', () => {
        const month = reportMonth.value;
        const rows = Array.from(document.querySelectorAll('#reportTable tbody tr'));
        rows.forEach(row => row.style.display = row.dataset.month.startsWith(month) ? '' : 'none');

        const newData = getChartData();
        stockChart.data.labels = newData.labels;
        stockChart.data.datasets[0].data = newData.stockIn;
        stockChart.data.datasets[1].data = newData.stockOut;
        stockChart.data.datasets[2].data = newData.currentStock;
        stockChart.update();
    });

    document.getElementById('resetReport').addEventListener('click', () => {
        reportMonth.value = '';
        const rows = Array.from(document.querySelectorAll('#reportTable tbody tr'));
        rows.forEach(row => row.style.display = '');
        const newData = getChartData();
        stockChart.data.labels = newData.labels;
        stockChart.data.datasets[0].data = newData.stockIn;
        stockChart.data.datasets[1].data = newData.stockOut;
        stockChart.data.datasets[2].data = newData.currentStock;
        stockChart.update();
    });
</script>
@endsection