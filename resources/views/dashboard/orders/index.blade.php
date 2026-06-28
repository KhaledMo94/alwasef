@extends('layouts.dashboard')

@section('title', __('Orders'))

@section('content')
    <livewire:orders.orders-index />
@endsection

