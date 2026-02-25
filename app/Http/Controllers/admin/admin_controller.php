<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\VotersImport;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;


class admin_controller extends Controller
{

         public function dashboard_index()
    {
    
        return view('admin.dashboard.dashboard_index');
    }

         public function category_index()
    {
    
        return view('admin.category.category_index');
    }

         public function item_index()
    {
    
        return view('admin.item.item_index');
    }

    
         public function supplier_index()
    {
    
        return view('admin.supplier.supplier_index');
    }

          public function employee_index()
    {
    
        return view('admin.employee.employee_index');
    }

         public function transaction_index()
    {
    
        return view('admin.transaction.transaction_index');
    }

          public function report_index()
    {
    
        return view('admin.report.report_index');
    }
}