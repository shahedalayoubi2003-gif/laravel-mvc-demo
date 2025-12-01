<!DOCTYPE html>
<html>
<head>
    <title>Features</title>
</head>
<body>
    <h1>Laravel Features</h1>
    <ul>
        @foreach($features as $feature)
            <li>{{ $feature }}</li>
        @endforeach
    </ul>
</body>
</html>
