<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hotel Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @livewireStyles
</head>
<body class="bg-gray-100">
    <nav class="bg-blue-600 text-white p-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">Hotel Management</h1>
            <div class="space-x-4">
                <a href="/" class="hover:underline">Dashboard</a>
                <a href="/rooms" class="hover:underline">Rooms</a>
                <a href="/bookings" class="hover:underline">Bookings</a>
                <a href="/customers" class="hover:underline">Customers</a>
            </div>
        </div>
    </nav>

    <main class="container mx-auto py-8 px-4">
        {{ $slot }}
    </main>

    @livewireScripts
</body>
</html>