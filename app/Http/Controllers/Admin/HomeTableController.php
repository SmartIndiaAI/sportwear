<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SystemSetting;
use Illuminate\Http\Request;

class HomeTableController extends Controller
{
    public function index()
    {
        $tableConfig = json_decode(SystemSetting::get('home_dynamic_table', '{"rows":2,"cols":2,"data":[]}'), true);
        return view('admin.home_table.index', compact('tableConfig'));
    }

    public function update(Request $request)
    {
        $rows = $request->input('rows', 1);
        $cols = $request->input('cols', 1);
        $data = $request->input('cell', []);

        $config = [
            'rows' => $rows,
            'cols' => $cols,
            'data' => $data
        ];

        SystemSetting::set('home_dynamic_table', json_encode($config));

        return back()->with('success', 'Home table updated successfully!');
    }
}
