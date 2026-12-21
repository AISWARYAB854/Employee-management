@extends('layout')
@section('content')
<div class="heading"><div><h1>Employees</h1><p>{{ $employees->total() }} records</p></div><a class="button" href="{{ route('employees.create') }}">Add employee</a></div>
<form method="GET" class="search"><label for="search">Search employees or departments</label><input id="search" name="search" maxlength="100" value="{{ $search }}" placeholder="Name, email, phone or department"><button>Search</button><a href="{{ route('employees.index') }}">Clear</a></form>
<div class="table-wrap"><table><thead><tr><th>Name</th><th>Phone number</th><th>Age</th><th>Date of birth</th><th>Department</th><th>Actions</th></tr></thead><tbody>
@forelse($employees as $employee)<tr><td>{{ $employee->name }}</td><td>{{ $employee->phone }}</td><td>{{ $employee->date_of_birth->age }}</td><td>{{ $employee->date_of_birth->format('d M Y') }}</td><td>{{ $employee->department->name }}</td><td class="actions"><a href="{{ route('employees.show',$employee) }}">View</a><a href="{{ route('employees.edit',$employee) }}">Edit</a><form method="POST" action="{{ route('employees.destroy',$employee) }}" onsubmit="return confirm('Delete this employee?')">@csrf @method('DELETE')<button class="danger">Delete</button></form></td></tr>
@empty<tr><td colspan="6">No employees found.</td></tr>@endforelse</tbody></table></div>
@include('pagination',['paginator'=>$employees])
@endsection
