<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\Staff\Department\StoreDepartmentRequest;
use App\Http\Requests\Staff\Department\UpdateDepartmentRequest;
use App\Http\Services\Staff\DepartmentService;
use App\Models\Staff\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function __construct(private DepartmentService $departmentService) {}

    public function index(Request $request)
    {
        $departments = $this->departmentService->getPaginatedDepartment($request);

        return view('staff.departments.index', compact('departments'));
    }

    public function create()
    {
        return view('staff.departments.create');
    }

    public function store(StoreDepartmentRequest $request)
    {
        $this->departmentService->create($request->validated());

        return redirect()->route('leader.departments.index')->with('success', 'Department Successfully Created');
    }

    public function edit(Department $department)
    {
        return view('staff.departments.edit', compact('department'));
    }

    public function update(UpdateDepartmentRequest $request, Department $department)
    {
        $this->departmentService->update($department, $request->validated());

        return redirect()->route('leader.departments.index')->with('success', 'Department Successfully Updated');
    }

    public function archived(Request $request)
    {
        $departments = $this->departmentService->getArchiveDepartment($request);

        return view('staff.departments.archive', compact('departments'));
    }

    public function archive(Department $department)
    {
        $this->departmentService->archive($department);

        return redirect()->route('leader.departments.index')->with('success', 'Department Successfully Archived');
    }

    public function restore($id)
    {
        $this->departmentService->restore($id);

        return redirect()->route('leader.departments.archived')->with('success', 'Department Successfully Restored');
    }

    public function forceDelete($id)
    {
        $this->departmentService->forceDelete($id);

        return redirect()->route('leader.departments.archived')->with('success', 'Department Successfully Deleted');
    }
}
