@extends('layouts.dashboard')

@section('title', __('Hotel Rooms'))

@section('content')
    <livewire:hotels.hotel-room-users-index :hotels="$hotels" />
@endsection
