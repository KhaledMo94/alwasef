@extends('layouts.dashboard')

@section('title', __('Delivery users'))

@section('content')
    <livewire:deliveries.deliveries-index :hotels="$hotels" />
@endsection
