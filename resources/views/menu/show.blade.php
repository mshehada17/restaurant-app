@extends('layouts.app')
@section('title', $item['name'])
@section('content')
<div class="card">
    <div class="card-body">
        <h1>{{ $item['name'] }}</h1>
        <p>السعر: {{ $item['price'] }} شيكل</p>
        <p>الصنف: {{ $item['category'] }}</p>
        <p>المكونات: {{ $item['ingredients'] }}</p>
        <a class="btn btn-secondary" href="{{ route('menu.index') }}">رجوع للقائمة</a>
    </div>
</div>
@endsection