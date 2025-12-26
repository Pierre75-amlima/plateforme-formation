<!DOCTYPE html>
<html>
<head>
    <title>Confirm Password</title>
</head>
<body>
    <h1>Please confirm your password before continuing</h1>
    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf
        <label for="password">Password</label>
        <input id="password" type="password" name="password" required autofocus>
        <button type="submit">Confirm Password</button>
    </form>
</body>
</html>
