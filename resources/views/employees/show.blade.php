@extends('layout')
@section('content')
<div class="heading"><h1>{{ $employee->name }}</h1><a href="{{ route('employees.edit',$employee) }}">Edit employee</a></div><section class="card">
@if($employee->profile_photo)<img class="avatar" src="{{ asset('storage/'.$employee->profile_photo) }}" alt="Profile photo of {{ $employee->name }}">@endif
<dl>@foreach(['email'=>'Email','phone'=>'Phone number','gender'=>'Gender','address'=>'Address'] as $field=>$label)<dt>{{ $label }}</dt><dd>{{ $employee->$field }}</dd>@endforeach<dt>Date of birth / Age</dt><dd>{{ $employee->date_of_birth->format('d M Y') }} / {{ $employee->date_of_birth->age }}</dd><dt>Department</dt><dd>{{ $employee->department->name }}</dd></dl></section><a href="{{ route('employees.index') }}">Back to employees</a>
@endsection
