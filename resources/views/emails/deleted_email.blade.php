<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deletion Email</title>
</head>

<body>
    <div>
        <h2>User Deleted</h2>
        <p>The user <strong>{{ $user->name }}</strong> ({{ $user->email }}) has been deleted.</p>
    </div>
</body>

</html>