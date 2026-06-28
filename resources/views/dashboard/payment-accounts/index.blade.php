@extends('layouts.dashboard')

@section('title', __('Payment accounts'))

@section('content')
    <livewire:payment-accounts.payment-accounts-index />
@endsection
