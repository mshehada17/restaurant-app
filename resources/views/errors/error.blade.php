@extends('layouts.app')
@section('title', 'الصفحة غير موجودة')
@section('content')
<div class="text-center">
    <h1>404</h1>
    <p>الصفحة غير موجودة</p>
    <a class="btn btn-primary" href="{{ route('home') }}">العودة للرئيسية</a>
</div>
@endsection
