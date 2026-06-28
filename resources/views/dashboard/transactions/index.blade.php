@extends('layouts.dashboard')

@section('title', __('Transactions'))

@section('content')
    <livewire:transactions.transactions-index />
@endsection
