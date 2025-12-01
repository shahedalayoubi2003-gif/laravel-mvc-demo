<!DOCTYPE html>
<html>
<head>
    <title>Team</title>
    <style>
        table, th, td { border: 1px solid black; border-collapse: collapse; padding: 8px; }
    </style>
</head>
<body>
    <h1>Our Team</h1>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Role</th>
            </tr>
        </thead>
        <tbody>
            @foreach($teamMembers as $member)
                <tr>
                    <td>{{ $member['name'] }}</td>
                    <td>{{ $member['role'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
