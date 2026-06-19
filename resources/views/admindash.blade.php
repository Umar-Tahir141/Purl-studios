<!DOCTYPE html>
<html>
<body>
    <h1>Welcome, Admin {{ auth()->user()->profile->first_name }}</h1>
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>
</body>
</html>