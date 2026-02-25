<x-layouts.app title="Login CS">
    <div class="mx-auto mt-10 max-w-md rounded border bg-white p-6">
        <h1 class="mb-1 text-xl font-semibold">Login Customer Service</h1>
        <p class="mb-6 text-sm text-slate-500">Masuk untuk mengelola order Klienix.</p>

        <form action="{{ route('login.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="mb-1 block text-sm font-medium">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full rounded border px-3 py-2" required>
                @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">Password</label>
                <input type="password" name="password" class="w-full rounded border px-3 py-2" required>
            </div>
            <button class="w-full rounded bg-slate-900 px-4 py-2 font-medium text-white">Login</button>
        </form>
    </div>
</x-layouts.app>
