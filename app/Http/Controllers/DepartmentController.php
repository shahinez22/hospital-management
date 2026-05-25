<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Doctor;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::withCount('doctors')->latest()->paginate(10);
        return view('admin.departments.index', compact('departments'));
    }

    public function show($id)
    {
        $department = Department::with(['doctors.user'])->findOrFail($id);
        return view('admin.departments.show', compact('department'));
    }

    public function create()
    {
        return view('admin.departments.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:departments',
            'description' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'total_beds' => 'required|integer|min:0',
            'available_beds' => 'required|integer|min:0|lte:total_beds',
            'services' => 'nullable|string',
        ]);

        Department::create([
            'name' => $request->name,
            'description' => $request->description,
            'location' => $request->location,
            'phone' => $request->phone,
            'email' => $request->email,
            'total_beds' => $request->total_beds,
            'available_beds' => $request->available_beds,
            'services' => $request->services ? explode(',', $request->services) : [],
            'is_active' => true,
        ]);

        return redirect()->route('departments.index')->with('success', 'Department created successfully.');
    }

    public function edit($id)
    {
        $department = Department::findOrFail($id);
        return view('admin.departments.edit', compact('department'));
    }

    public function update(Request $request, $id)
    {
        $department = Department::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:departments,name,' . $id,
            'description' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'total_beds' => 'required|integer|min:0',
            'available_beds' => 'required|integer|min:0|lte:total_beds',
            'services' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $department->update([
            'name' => $request->name,
            'description' => $request->description,
            'location' => $request->location,
            'phone' => $request->phone,
            'email' => $request->email,
            'total_beds' => $request->total_beds,
            'available_beds' => $request->available_beds,
            'services' => $request->services ? explode(',', $request->services) : [],
            'is_active' => $request->boolean('is_active', $department->is_active),
        ]);

        return redirect()->route('departments.index')->with('success', 'Department updated successfully.');
    }

    public function updateBeds(Request $request, $id)
    {
        $department = Department::findOrFail($id);

        $request->validate([
            'available_beds' => 'required|integer|min:0|lte:total_beds',
        ]);

        $department->update(['available_beds' => $request->available_beds]);

        return back()->with('success', 'Bed count updated successfully.');
    }

    public function destroy($id)
    {
        $department = Department::findOrFail($id);
        $department->update(['is_active' => false]);
        return redirect()->route('departments.index')->with('success', 'Department deactivated successfully.');
    }

    public function departmentDoctors($id)
    {
        $department = Department::findOrFail($id);
        $doctors = Doctor::with('user')->where('department_id', $id)->where('is_available', true)->get();
        return response()->json($doctors);
    }
}
