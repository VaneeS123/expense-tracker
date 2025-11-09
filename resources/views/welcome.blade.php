@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="title">Expense Tracker</h1>

    <!-- Add Expense Form -->
    <form action="{{ route('expenses.store') }}" method="POST" class="expense-form">
    @csrf
    <input type="text" name="description" placeholder="Опис" required>
    <input type="number" name="amount" step="0.01" placeholder="Износ" required>
    <input type="text" name="category" placeholder="Категорија">
    <input type="date" name="date" required>
    <button type="submit">Додади</button>
</form>


    <!-- Expenses Table -->
    <table>
        <thead>
            <tr>
                <th>Опис</th>
                <th>Износ</th>
                <th>Категорија</th>
                <th>Датум</th>
                <th>Акција</th>
            </tr>
        </thead>
        <tbody>
            @foreach($expenses as $expense)
            <tr>
                <td>{{ $expense->description }}</td>
                <td>{{ $expense->amount }}</td>
                <td>{{ $expense->category ?? '-' }}</td>
                <td>{{ $expense->date }}</td>
                <td>
                    <a href="{{ route('expenses.edit', $expense) }}">✏️</a>
                    <form action="{{ route('expenses.destroy', $expense) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit">🗑️</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
