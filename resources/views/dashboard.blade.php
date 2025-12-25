@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Dashboard Coffee Time</h2>
    <p>Selamat datang di sistem manajemen Coffee Time.</p>
    <a href="{{ route('coffee.index') }}" class="btn btn-primary">
        Kelola Data Coffee Shop
    </a>
</div>
@endsection
