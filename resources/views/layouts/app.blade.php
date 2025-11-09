<!DOCTYPE html>
<html>
<head>
    <title>Expense Tracker</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
body {
    font-family: Arial, sans-serif;
    background-color: #f5f5f5;
    padding: 20px;
}
.container {
    max-width: 900px;
    margin: auto;
    background-color: #fff;
    padding: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}
.title {
    text-align: center;
    color: #333;
    margin-bottom: 20px;
}
.expense-form input, .expense-form button {
    padding: 8px;
    margin-right: 5px;
    margin-bottom: 10px;
}
.expense-form button {
    background-color: #007BFF;
    color: white;
    border: none;
    cursor: pointer;
}
.expense-form button:hover {
    background-color: #0056b3;
}
table {
    width: 100%;
    border-collapse: collapse;
}
th, td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #ddd;
}
th {
    background-color: #007BFF;
    color: white;
}
tr:hover {
    background-color: #f1f1f1;
}
</style>

</head>
<body>
    @yield('content')
</body>
</html>
