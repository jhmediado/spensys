<!DOCTYPE html>
<html>
<head>
    <title>Secure Log Access</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 50px; }
        input[type=password] { padding: 10px; font-size: 16px; width: 250px; }
        button { padding: 10px 20px; font-size: 16px; margin-left: 10px; }
        .error { color: red; margin-top: 10px; }
    </style>
</head>
<body>
    <h2>Admin Log Access</h2>
    <form method="POST" action="{{ route('logs.verify') }}">
        @csrf
        <label for="password">Admin Password:</label>
        <input type="password" name="password" id="password" required>
        <button type="submit">View Logs</button>
    </form>

    @if ($errors->any())
        <div class="error">{{ $errors->first('password') }}</div>
    @endif
</body>
</html>