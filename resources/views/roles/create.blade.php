@extends("layouts.master")

@section('content-title')
    Add role
@endsection

@section('content-sub-title')
    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i></a></li>
    <li class="breadcrumb-item"><a href="{{ route('roles.index') }}">Roles</a></li>
    <li class="breadcrumb-item active">Add role</li>
@endsection

@section("content")
<form action="{{ route('roles.store') }}" method="post" class="col-12">
    <div class="row">
    @csrf
    @include('roles._form')
    </div>
</form>
@endsection

@push("page_scripts")
    @include('partials.notification')
@endpush
