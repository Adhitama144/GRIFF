@extends('layouts.template-dashboard')

@section('title', 'Dashboard')

@section('content')
<h1>Hello {{ Auth::user()->name }}</h1>
@endsection