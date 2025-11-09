@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Измени расход</h1>

    <form action="{{ route('expenses.update', $expense) }}" method="POST">
        @csrf
        @method('PUT')

        <input type="text" name="description" value="{{ $expense->description }}" required>
        <input type="number" name="amount" step="0.01" value="{{ $expense->amount }}" required>
        <input type="text" name="category" value="{{ $expense->category }}">
        <input type="date" name="date" value="{{ $expense->date }}" required>

        <button type="submit">Зачувај</button>
    </form>
</div>
@endsection
