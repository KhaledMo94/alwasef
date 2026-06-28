@extends('layouts.dashboard')

@section('title', __('Products'))

@section('content')
    <livewire:products.product-index />
@endsection
