@extends('layouts.dashboard')

@section('title', __('Cash registers'))

@section('content')
    <livewire:cash-registers.cash-registers-index />
@endsection

