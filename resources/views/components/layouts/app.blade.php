<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Klienix' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800">
    <div class="min-h-screen">
        @auth
            <header class="border-b bg-white">
                <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3">
                    <div>
                        <p class="text-sm text-slate-500">Klienix</p>
                        <p class="text-lg font-semibold">Panel Customer Service</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('dashboard') }}" class="rounded bg-slate-100 px-3 py-2 text-sm font-medium">Dashboard</a>
                        <a href="{{ route('orders.create') }}" class="rounded bg-slate-900 px-3 py-2 text-sm font-medium text-white">Input Order</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="rounded bg-red-600 px-3 py-2 text-sm font-medium text-white">Logout</button>
                        </form>
                    </div>
                </div>
            </header>
        @endauth

        <main class="mx-auto max-w-7xl p-4">
            @if (session('success'))
                <div class="mb-4 rounded border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>
</body>
</html>
