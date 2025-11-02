@extends('layouts.app')
@section('title','Dashboard')
@section('content')
<h1>Selamat datang, {{ auth()->user()->username }}</h1>
<div class="dashboard-links">
    <a href="{{ route('transactions.view') }}" class="btn">Transaksi</a>
    <a href="{{ route('wishlists.view') }}" class="btn">Wishlist & Analisis</a>
    <a href="{{ route('feedbacks.view') }}" class="btn">Feedback</a>
</div>
@endsection
