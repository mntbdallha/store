@extends('layouts.admin')
@section('content')
<div class="py-5">
    <table class="table">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">اسم الصنف</th>
                <th scope="col">الأحداث</th>


            </tr>
        </thead>
        <tbody>
            @foreach ($categories as $key => $category )
             <tr>
                <th scope="row">{{ ++$key }}</th>
                <td>{{ $category->name }}</td>
                <td>
                    <a href="{{ url('products/delete/'.$category->id) }}"class="btn btn-danger">حذف</a>
                    <a href="{{ url('products/edit/'.$category->id) }}"class="btn btn-info">تعديل</a>

                </td>
            </tr>
            @endforeach
           
        </tbody>
    </table>
</div>
@endsection