<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>User Info</title>
</head>

<body>
    <h2>Hello {{ $user->name }},</h2>

    <p>Here is your account information:</p>

    <ul>
        <li><strong>Email:</strong> {{ $user->email }}</li>
        <li><strong>Phone:</strong> {{ $user->phone ?? 'N/A' }}</li>
        <li><strong>Role:</strong> {{ ucfirst($user->role) }}</li>
        <li><strong>Description:</strong> {{ $user->description ?? 'No description' }}</li>
        <li><strong>Created at:</strong> {{ $user->created_at->format('Y-m-d H:i') }}</li>
    </ul>

    @if ($user->photo)
        <p><strong>Profile Photo:</strong></p>
        <img src="{{ asset($user->photo) }}" alt="Profile Photo" width="150">
    @endif

    <p>Regards,<br>Admin Team</p>
</body>

</html>
