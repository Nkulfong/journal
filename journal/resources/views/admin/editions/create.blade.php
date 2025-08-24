@extends('layouts.admin')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-md">
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Ajouter un nouveau journal</h1>
    {{-- Le formulaire est maintenant dans le partial 'form.blade.php' --}}
    @include('admin.editions.form')
</div>
@endsection
