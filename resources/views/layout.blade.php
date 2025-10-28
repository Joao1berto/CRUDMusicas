<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Músicas</title> 
    @vite(['resources/js/app.js'])
    <style>
        html, body {
            height: 100%;
            margin: 0;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
    @component('navbar')
    @endcomponent
    <main role='main' class="flex-grow-1 d-flex align-items-center justify-content-center"> 
        <div class='container-lg'>
            @hasSection('content')
                @yield('content')
            @endif
        </div>
    </main>
</body>
</html>
