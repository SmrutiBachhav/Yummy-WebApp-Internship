<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title></title>
</head>
<body>
    <h2>Booking Approved :)</h2>

    <p>Hello {{ $details['name'] }},</p>

    <p>{{ $mailMessage }}</p>

    <p>
    Date: {{ $details['date'] }} <br>
    Time: {{ $details['time'] }} <br>
    Guests: {{ $details['people'] }}
    </p>

    <p>We look forward to serving you at <b>Yummy</b></p>
</body>
</html>