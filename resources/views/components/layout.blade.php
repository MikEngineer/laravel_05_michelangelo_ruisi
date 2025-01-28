<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invio Mail</title>
    @vite('resources/css/app.css')
</head>

<body>

    <x-navbar />
    
    <div class="container-fluid min-vh-100">

        {{ $slot }}

    </div>

    @vite('resources/js/app.js')
</body>

</html>
