<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    @session('success')
        <p style="background:PaleGreen;"> {{ $value }}</p>
    @endsession
    <ul>
        @foreach ($dvds as $dvd)
        <li style="line-height: 1.5em;">
            {{ $dvd->title }} - {{ $dvd->release_year }}
            @foreach ($dvd->languages as $language)
                <span style="background:orange;padding:0.2em 0.5em;margin-right:0.2em;border-radius:99em;"> {{ $language->name }}</span>
            @endforeach
        </li>
        @endforeach
    </ul>
    <a href="/dvds/create">Create new DVD</a>
</body>
</html>
