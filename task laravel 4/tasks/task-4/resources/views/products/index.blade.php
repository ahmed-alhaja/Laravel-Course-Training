@extends('layouts.dashboard')
@section('title', 'Products')
@section('page-name', 'Products')
@section('page-actions')
    <x-button href="{{ route('products.create') }}">
        + Create Product
    </x-button>
@endsection
@section('content')

@endsection
