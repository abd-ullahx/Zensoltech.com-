@extends('admin.layouts.app') 

@section('title', 'ZENSOL-Admin Dashboard')

@section('content')

<h1>Welcome, {{ Auth::user()->name }}</h1>
<p>This is your admin dashboard.</p>

@endsection