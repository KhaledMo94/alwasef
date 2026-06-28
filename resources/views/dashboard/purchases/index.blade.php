@extends('layouts.dashboard')

@section('title', __('Purchases'))

@section('content')
    <livewire:purchases.purchases-index />
@endsection
