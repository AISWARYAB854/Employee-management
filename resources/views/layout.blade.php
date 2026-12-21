<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Employee Management</title><link rel="stylesheet" href="{{ asset('app.css') }}"></head><body>
<header><strong>Employee Management</strong>@auth<nav><a href="{{ route('employees.index') }}">Employees</a><a href="{{ route('departments.index') }}">Departments</a><form method="POST" action="{{ route('logout') }}">@csrf<button>Logout</button></form></nav>@endauth</header>
<main>@if(session('status'))<p class="success" role="status">{{ session('status') }}</p>@endif
@if($errors->any())<div class="errors" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
@yield('content')</main></body></html>
