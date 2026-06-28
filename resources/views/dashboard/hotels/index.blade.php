@extends('layouts.dashboard')

@section('title', __('Hotels'))

@section('content')
    <livewire:hotels.hotels-index />
@endsection
