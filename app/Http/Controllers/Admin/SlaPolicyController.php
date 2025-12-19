<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SlaPolicyController extends Controller
{
    public function index()
    {
        $policies = \App\Models\SlaPolicy::orderBy('name')->get();
        return view('admin.sla.index', compact('policies'));
    }

    public function create()
    {
        return view('admin.sla.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'priority' => 'required|string|unique:sla_policies,priority',
            'response_time' => 'required|integer|min:1',
            'resolution_time' => 'required|integer|min:1',
        ]);

        \App\Models\SlaPolicy::create($request->all());

        return redirect()->route('admin.sla.index')->with('status', 'SLA Policy created successfully.');
    }

    public function edit($id)
    {
        $policy = \App\Models\SlaPolicy::findOrFail($id);
        return view('admin.sla.edit', compact('policy'));
    }

    public function update(Request $request, $id)
    {
        $policy = \App\Models\SlaPolicy::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'priority' => 'required|string|unique:sla_policies,priority,'.$id,
            'response_time' => 'required|integer|min:1',
            'resolution_time' => 'required|integer|min:1',
        ]);

        $policy->update($request->all());

        return redirect()->route('admin.sla.index')->with('status', 'SLA Policy updated successfully.');
    }

    public function destroy($id)
    {
        $policy = \App\Models\SlaPolicy::findOrFail($id);
        $policy->delete();
        return redirect()->route('admin.sla.index')->with('status', 'SLA Policy deleted successfully.');
    }
}
