<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    public function index(Request $r)
    {
        $r->validate(['search' => 'nullable|string|max:100']);
        $search = trim($r->query('search', ''));
        $employees = Employee::with('department')->when($search !== '', fn ($q) => $q->where(fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%")->orWhere('phone', 'like', "%{$search}%")->orWhereHas('department', fn ($q) => $q->where('name', 'like', "%{$search}%"))))->orderBy('name')->orderBy('id')->paginate(10)->withQueryString();

        return view('employees.index', compact('employees', 'search'));
    }

    public function create()
    {
        return view('employees.form', ['employee' => new Employee, 'departments' => Department::orderBy('name')->get()]);
    }

    public function edit(Employee $employee)
    {
        return view('employees.form', ['employee' => $employee, 'departments' => Department::orderBy('name')->get()]);
    }

    public function show(Employee $employee)
    {
        $employee->load('department');

        return view('employees.show', compact('employee'));
    }

    private function save(Request $r, Employee $employee)
    {
        $data = $r->validate(['name' => 'required|string|max:150', 'email' => ['required', 'email', 'max:255', Rule::unique('employees')->ignore($employee->id)], 'phone' => ['required', 'regex:/^[+0-9() .-]{7,30}$/'], 'date_of_birth' => 'required|date|before_or_equal:today', 'gender' => ['required', Rule::in(['Male', 'Female', 'Other'])], 'address' => 'required|string|max:2000', 'department_id' => 'required|exists:departments,id', 'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048']);
        unset($data['profile_photo']);
        $old = $employee->profile_photo;
        $path = $r->file('profile_photo')?->store('profiles', 'public');
        if ($path) {
            $data['profile_photo'] = $path;
        }
        try {
            $employee->fill($data)->save();
        } catch (\Throwable $e) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }throw $e;
        }
        if ($path && $old) {
            Storage::disk('public')->delete($old);
        }

        return redirect()->route('employees.index')->with('status', 'Employee saved.');
    }

    public function store(Request $r)
    {
        return $this->save($r, new Employee);
    }

    public function update(Request $r, Employee $employee)
    {
        return $this->save($r, $employee);
    }

    public function destroy(Employee $employee)
    {
        $path = $employee->profile_photo;
        $employee->delete();
        if ($path) {
            Storage::disk('public')->delete($path);
        }

return redirect()->route('employees.index')->with('status','Employee deleted.');
    }
}
