<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>{{ $title ?? 'Chirper' }}</title>
</head>

<body class="flex flex-col min-h-screen bg-[#1e1e2e] text-[#cdd6f4]">
    <x-Navbar />
    <main class="flex-grow flex items-center justify-center">
        {{ $Card }}
    </main>

    <x-footer />
</body>

</html>
