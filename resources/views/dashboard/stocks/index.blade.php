@extends('layouts.dashboard')

@section('title', __('Stock overview'))

@section('content')
    <livewire:stocks.stocks-index />
@endsection
