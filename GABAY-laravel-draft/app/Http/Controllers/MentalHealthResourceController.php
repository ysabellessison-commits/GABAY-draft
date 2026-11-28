<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\MentalHealthResource;
use Illuminate\Http\Request;

class MentalHealthResourceController extends Controller
{
    public function index(Request $request)
    {
        $items = MentalHealthResource::when($request->type, fn ($q, $v) => $q->where('type', $v))
            ->orderBy('name')->paginate(20)->withQueryString();

        return view('resources.index', ['items' => $items]);
    }

    public function create()
    {
        return view('resources.form');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => ['required', 'in:Professional,Institute'],
            'name' => ['required', 'string', 'max:150'],
            'specialty' => ['nullable', 'string', 'max:150'],
            'contact' => ['nullable', 'string', 'max:150'],
            'address' => ['nullable', 'string', 'max:255'],
        ]);
        $item = MentalHealthResource::create($data);
        AuditLog::record('resource.create', $item->name);

        return redirect()->route('resources.index')->with('status', 'Resource added.');
    }

    public function destroy(Request $request, MentalHealthResource $resource)
    {
        abort_unless($request->user()->isAdmin(), 403);
        AuditLog::record('resource.delete', $resource->name);
        $resource->delete();

        return back()->with('status', 'Resource removed.');
    }
}
