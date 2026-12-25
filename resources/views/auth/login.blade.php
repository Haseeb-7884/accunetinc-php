<x-layouts.app title="Sign in" :index="false">
    <main id="main" class="flex flex-1 items-center bg-brand-700 bg-grid px-5 pt-28 pb-16 sm:pt-32">
        <div class="mx-auto w-full max-w-md">
            <form method="post" action="{{ route('login.store') }}" class="rounded-2xl bg-white p-6 shadow-xl ring-1 shadow-brand-950/10 ring-slate-200 sm:p-8">
                @csrf
                <input type="hidden" name="next" value="{{ old('next', is_string(request('next')) ? request('next') : '') }}">
                <h1 class="text-2xl font-extrabold tracking-tight">Sign in</h1>
                <p class="mt-1 text-sm text-slate-500">Admin and vendor partner accounts.</p>
                <div class="mt-6 space-y-4">
                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-medium">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required class="field-input">
                    </div>
                    <div>
                        <label for="password" class="mb-1.5 block text-sm font-medium">Password</label>
                        <input id="password" name="password" type="password" autocomplete="current-password" required class="field-input">
                    </div>
                </div>
                <div class="mt-4 space-y-2">
                    @if ($errors->any())
                        <p role="alert" class="rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</p>
                    @endif
                    @if (session('link_sent'))
                        <p role="status" class="rounded-lg bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('link_sent') }}</p>
                    @endif
                </div>
                <button type="submit" class="mt-6 w-full rounded-md bg-brand-700 py-3.5 text-sm font-bold tracking-wider text-white uppercase transition hover:bg-brand-800">Sign in</button>
                <button type="submit" formaction="{{ route('password.email') }}" formnovalidate class="btn mt-3 w-full text-sm font-semibold text-brand-700 hover:underline"><x-icon name="send" />Forgot password? Email me a reset link</button>
            </form>
            <p class="mt-6 text-center text-sm text-white/75">
                Want to sell through Accunet? <a href="/partners" class="font-semibold text-gold-400 hover:underline">Apply as a vendor</a>
            </p>
        </div>
    </main>
</x-layouts.app>
