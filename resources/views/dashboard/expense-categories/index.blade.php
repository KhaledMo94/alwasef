@extends('layouts.dashboard')

@section('title', __('Expense categories'))

@section('content')
    <livewire:expense-categories.expense-categories-index />
@endsection
