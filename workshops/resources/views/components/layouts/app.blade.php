@props(['title' => 'Home'])
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $title }} | Training Institute</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900">
<div class="flex min-h-screen flex-col">
<x-navbar />
<main class="mx-auto flex w-full max-w-7xl flex-1 flex-col px-4 py-6 sm:px-6 md:px-8 md:py-8">
<x-alert />
{{ $slot }}
</main>
    <x-footer />
</div>
</body>
</html>
