<x-layouts.app title="Login">
    <div class="mx-auto w-full max-w-md py-6 sm:py-10">
        <div class="rounded-md border border-stone-200 bg-white p-5 shadow-sm sm:p-7">
            <div class="mb-6 text-center">
                <h1 class="text-2xl font-semibold text-stone-900">Login</h1>
                <p class="mt-1 text-sm text-stone-600">Sign in to manage courses and students.</p>
            </div>

            <form action="{{ route('login.store') }}" method="POST" class="space-y-4">
                @csrf

                <x-form-input name="email" label="Email" type="email" />

                <x-form-input name="password" label="Password" type="password" />

                <button type="submit" class="inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-800 px-4 py-2 text-sm font-medium text-white hover:bg-blue-900">Login</button>
            </form>

            <p class="mt-4 text-center text-sm text-stone-600">
                Don't have an account?
                <a href="{{ route('register') }}" class="font-medium text-blue-800 underline hover:text-blue-900">Register</a>
            </p>
        </div>
    </div>
</x-layouts.app>
