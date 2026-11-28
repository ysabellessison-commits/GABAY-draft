<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\FieldOption;
use Illuminate\Http\Request;

class FieldOptionController extends Controller
{
    public function index()
    {
        return view('admin.options', ['options' => FieldOption::orderBy('label')->get()->groupBy('group')]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'group' => ['required', 'in:'.implode(',', array_keys(FieldOption::GROUPS))],
            'label' => ['required', 'string', 'max:100'],
        ]);
        FieldOption::firstOrCreate($data);
        AuditLog::record('option.create', "{$data['group']}: {$data['label']}");

        return back()->with('status', 'Option added.');
    }

    public function destroy(FieldOption $option)
    {
        AuditLog::record('option.delete', "{$option->group}: {$option->label}");
        $option->delete();

        return back()->with('status', 'Option removed.');
    }
}
