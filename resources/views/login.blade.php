@extends('layout')
@section('content')
<section class="login"><h1>Administrator login</h1><p>Sign in to manage your team.</p><form method="POST" action="{{ route('login.store') }}">@csrf
<label>Email<input type="email" name="email" value="{{ old('email') }}" required autocomplete="username" autofocus></label>
<label>Password<input type="password" name="password" required autocomplete="current-password"></label><button>Sign in</button></form></section>
@endsection
