<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DepartmentController extends Controller
{
    public function index()
    {
        return view('departments.index', ['departments' => Department::withCount('employees')->orderBy('name')->paginate(10)]);
    }

    public function store(Request $r)
    {
        Department::create($r->validate(['name' => 'required|string|max:150|unique:departments']));

        return back()->with('status', 'Department created.');
    }

    public function update(Request $r, Department $department)
    {
        $department->update($r->validate(['name' => ['required', 'string', 'max:150', Rule::unique('departments')->ignore($department->id)]]));

        return back()->with('status', 'Department updated.');
    }

    public function destroy(Department $department)
    {
        if ($department->employees()->exists()) {
            return back()->withErrors(['department' => 'Reassign employees before deleting this department.']);
        }try {
            $department->delete();
        } catch (QueryException $e) {
            if ($department->employees()->exists()) {
                return back()->withErrors(['department' => 'Department has employees.']);
            }throw $e;
        }

return back()->with('status', 'Department deleted.');
    }
}
