@extends('layouts.dashboard')
@section('title', 'Categories')
@section('page-name', 'Categories')
@section('page-actions')
    <x-button href="{{ route('categories.create') }}">
        + Create Category
    </x-button>
@endsection
@section('content')

@endsection
