<x-layouts.app title="Set your password" :index="false">
    <main id="main" class="flex flex-1 items-center bg-brand-700 bg-grid px-5 pt-28 pb-16 sm:pt-32">
        <div class="mx-auto w-full max-w-md">
            <form method="post" action="{{ route('password.store', $kind) }}" class="rounded-2xl bg-white p-6 shadow-xl ring-1 shadow-brand-950/10 ring-slate-200 sm:p-8">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <input type="hidden" name="email" value="{{ $email }}" autocomplete="username">
                <h1 class="text-2xl font-extrabold tracking-tight">Set your password</h1>
                <p class="mt-1 text-sm text-slate-500">Choose a password for your Accunet account (at least 8 characters).</p>
                <div class="mt-6 space-y-4">
                    @foreach (['password' => 'New password', 'confirm' => 'Confirm password'] as $name => $label)
                        <x-form.field :name="$name" :label="$label">
                            <input id="{{ $name }}" name="{{ $name }}" type="password" autocomplete="new-password" minlength="8" required aria-describedby="{{ $name }}-error" class="field-input">
                        </x-form.field>
                    @endforeach
                </div>
                <button type="submit" class="btn mt-6 w-full rounded-md bg-brand-700 py-3.5 text-sm font-bold tracking-wider text-white uppercase transition hover:bg-brand-800"><x-icon name="check" />Save and continue</button>
            </form>
        </div>
    </main>
</x-layouts.app>
