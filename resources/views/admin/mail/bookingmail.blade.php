<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $subject }}</title>
</head>
<body>
    <h3>Hello Admin</h3>
    <h2>{{ $mailMessage }}</h2>
    <p>Name: {{ $details['name'] }}</p>
    <p>Email: {{ $details['email'] }}</p>
    <p>Phone: {{ $details['phone'] }}</p>
    <p>Date: {{ $details['date'] }}</p>
    <p>Time: {{ $details['time'] }}</p>
    <p>Number of people: {{ $details['people'] }}</p>
    @if($details['message'])    <p>Message: {{ $details['message'] }}</p>
    @else <p>Message: No Message</p>
    @endif
</body>
</html>