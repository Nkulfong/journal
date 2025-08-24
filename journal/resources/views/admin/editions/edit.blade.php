@extends('layouts.admin')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-md">
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Modifier : {{ $edition->title }}</h1>
    <form action="{{ route('admin.editions.update', $edition) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.editions.form')
    </form>
</div>
@endsection
