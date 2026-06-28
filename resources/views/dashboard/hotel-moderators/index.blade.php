@extends('layouts.dashboard')

@section('title', __('Hotel Moderators'))

@section('content')
    <livewire:hotels.hotel-moderators-index :hotels="$hotels" />
@endsection
