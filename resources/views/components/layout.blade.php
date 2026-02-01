<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <title>Document</title>
</head>

<body>

    
    <div class="container-fluid bg-custom-img px-0 mx-0 min-vh-100">

        <x-navbar />

        {{ $slot }}


    </div>


</body>

</html>
