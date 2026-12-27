@extends('layouts.app')

@section('title','قائمة الطعام')

@section('content')
<h1>قائمة الطعام</h1>

<table class="table table-bordered align-middle">
    <tr>
        <th>#</th>
        <th>الاسم</th>
        <th>السعر</th>
        <th></th>
    </tr>
          @forelse ($menu as $id=> $value)
        <tr @class(['table-warning' => $loop->first])>
            <td>{{ $loop->iteration }}</td>
            <td>
                {{ $value['name'] }}
                @if ($value['price'] < 50)
                    <span class="badge bg-danger">عرض خاص</span>
                @endif
            </td>
            <td>{{ $value['price'] }} شيكل</td>
            <td>
                <a class="btn btn-sm btn-primary"
                   href="{{ route('menu.show',$id) }}">التفاصيل</a>
            </td>
        </tr>
    @empty
        <tr><td colspan="4" class="text-center">ً لا يوجد عناصر حاليا</td></tr>
    @endforelse
</table>
@endsection
{{-- <table class="table table-striped">
    <thead>
        <tr>
            <th>الرقم</th>
            <th>القائمة</th>
            <th>السعر</th>
        </tr>
    </thead>
    <tbody>
          @forelse ($menu as $id=> $value)
            <tr @class(['table-warning' => $loop->first])>
                <td>{{ $loop->iteration }}</td>
                <td><a href="{{ route('menu.show', $id) }}">{{ $value['name'] }}</a></td>
                <td>{{ $value['price'] }} شيكل</td>
            </tr>
        @empty
            <tr>
                <td colspan="3" class="text-center">لا توجد أطعمة حالياً</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection --}}


