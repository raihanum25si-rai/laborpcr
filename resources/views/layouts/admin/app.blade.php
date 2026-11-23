<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Lab PCR</title>
    @include('layouts.admin.css')
</head>
<body>

    @include('layouts.admin.sidebar')

    <div class="main-wrapper">
        @include('layouts.admin.header')

        <main class="p-4">
            @yield('content')
        </main>

        @include('layouts.admin.footer')
    </div>

    @include('layouts.admin.js')
</body>
</html>
