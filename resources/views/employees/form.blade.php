@extends('layout')
@section('content')
<h1>{{ $employee->exists ? 'Edit employee' : 'Add employee' }}</h1>
@if($departments->isEmpty())<p>Create a <a href="{{ route('departments.index') }}">department</a> first.</p>@endif
<form method="POST" enctype="multipart/form-data" action="{{ $employee->exists ? route('employees.update',$employee) : route('employees.store') }}" class="card">@csrf @if($employee->exists)@method('PUT')@endif
<div class="grid">
<label>Name<input name="name" maxlength="150" value="{{ old('name',$employee->name) }}" required></label>
<label>Email<input type="email" name="email" maxlength="255" value="{{ old('email',$employee->email) }}" required></label>
<label>Phone number<input type="tel" name="phone" maxlength="30" value="{{ old('phone',$employee->phone) }}" required></label>
<label>Date of birth<input type="date" name="date_of_birth" max="{{ now()->toDateString() }}" value="{{ old('date_of_birth',$employee->date_of_birth?->format('Y-m-d')) }}" required></label>
<label>Gender<select name="gender" required><option value="">Select gender</option>@foreach(['Male','Female','Other'] as $gender)<option @selected(old('gender',$employee->gender)===$gender)>{{ $gender }}</option>@endforeach</select></label>
<label>Department<select name="department_id" required><option value="">Select department</option>@foreach($departments as $department)<option value="{{ $department->id }}" @selected(old('department_id',$employee->department_id)==$department->id)>{{ $department->name }}</option>@endforeach</select></label>
</div><label>Address<textarea name="address" maxlength="2000" required>{{ old('address',$employee->address) }}</textarea></label>
<label>Profile photo (JPG, PNG, WebP; up to 2 MB)<input type="file" name="profile_photo" accept="image/jpeg,image/png,image/webp"></label>
@if($employee->profile_photo)<img class="avatar" src="{{ asset('storage/'.$employee->profile_photo) }}" alt="Current profile photo">@endif
<div class="actions"><button @disabled($departments->isEmpty())>Save employee</button><a href="{{ route('employees.index') }}">Cancel</a></div></form>
@endsection
