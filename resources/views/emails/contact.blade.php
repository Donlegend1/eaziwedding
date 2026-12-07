<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Contact message</title>
</head>
<body style="font-family: sans-serif; line-height: 1.5; color: #111;">
    <h2>New contact message</h2>
    <p><strong>Name:</strong> {{ $payload['name'] }}</p>
    <p><strong>Email:</strong> {{ $payload['email'] }}</p>
    <p><strong>Subject:</strong> {{ $payload['subject'] }}</p>
    <p><strong>Message:</strong></p>
    <p>{{ $payload['message'] }}</p>
</body>
</html>
