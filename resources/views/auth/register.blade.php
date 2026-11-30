<x-guest-layout>
    <x-slot:title>Daftar - {{ config('app.name') }}</x-slot:title>
    <x-slot:panel>
        <div class="max-w-xl">
            <h1 class="text-3xl font-semibold leading-tight tracking-tight text-white sm:text-4xl lg:text-5xl">
                Kendalikan kondisi finansial Anda secara terstruktur.
            </h1>
            <p class="mt-5 text-base leading-7 text-white/90">
                Catat pemasukan dan pengeluaran, pantau saldo dompet, atur anggaran, dan pindai struk dengan OCR.
            </p>
            <div class="mt-10 flex items-center gap-3 text-white/90">
                <span class="h-px w-12 bg-white/40"></span>
                <span class="text-sm">Catatan rapi, keputusan lebih jelas.</span>
            </div>
        </div>
    </x-slot:panel>
    <x-slot:header>Buat akun baru</x-slot:header>
    <x-slot:subtext>
        Sudah punya akun?
        <a href="{{ route('login') }}" class="rounded-sm font-medium text-emerald-700 hover:text-emerald-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700">
            masuk sekarang
        </a>
    </x-slot:subtext>

    @if ($errors->has('google'))
        <div class="mb-4">
            <x-alert type="danger">{{ $errors->first('google') }}</x-alert>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <div>
            <x-label for="name" value="Nama Lengkap" />
            <x-input
                id="name"
                type="text"
                name="name"
                :value="old('name')"
                required
                autofocus
                autocomplete="name"
                :error="$errors->has('name')"
                placeholder="Budi Santoso"
                class="mt-1"
            />
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <div>
            <x-label for="email" value="Email" />
            <x-input
                id="email"
                type="email"
                name="email"
                :value="old('email')"
                required
                autocomplete="username"
                :error="$errors->has('email')"
                placeholder="nama@email.com"
                class="mt-1"
            />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div>
            <x-label for="password" value="Kata Sandi" />
            <x-input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="new-password"
                :error="$errors->has('password')"
                placeholder="Minimal 8 karakter"
                class="mt-1"
            />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div>
            <x-label for="password_confirmation" value="Konfirmasi Kata Sandi" />
            <x-input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
                :error="$errors->has('password_confirmation')"
                placeholder="Ulangi kata sandi"
                class="mt-1"
            />
            <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>

        <div>
            <x-button type="submit" class="min-h-11 w-full bg-emerald-700! hover:bg-emerald-800! focus-visible:outline-emerald-700!">
                Daftar Akun
            </x-button>
        </div>
    </form>

    <div class="mt-6 flex items-center gap-3 text-xs text-neutral-500">
        <span class="h-px flex-1 bg-neutral-200"></span>
        <span>atau</span>
        <span class="h-px flex-1 bg-neutral-200"></span>
    </div>

    <a
        href="{{ route('auth.google.redirect') }}"
        class="mt-4 inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-lg border border-neutral-300 bg-white px-4 text-sm font-medium text-neutral-800 shadow-sm transition hover:bg-neutral-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700"
    >
        <svg class="h-4 w-4" viewBox="0 0 18 18" aria-hidden="true" focusable="false">
            <path fill="#EA4335" d="M17.64 9.2045c0-.6381-.0573-1.2518-.1636-1.8409H9v3.4814h4.8436c-.2086 1.125-.8427 2.0782-1.7959 2.7164v2.2581h2.9087c1.7018-1.5668 2.6836-3.874 2.6836-6.615z"/>
            <path fill="#34A853" d="M9 18c2.43 0 4.4673-.806 5.9564-2.1805l-2.9087-2.2581c-.8059.54-1.8368.859-3.0477.859-2.344 0-4.3282-1.5831-5.036-3.7104H.9574v2.3318C2.4382 15.9832 5.4818 18 9 18z"/>
            <path fill="#FBBC05" d="M3.964 10.71c-.18-.54-.2822-1.1168-.2822-1.71s.1023-1.17.2823-1.71V4.9582H.9573A8.9965 8.9965 0 0 0 0 9c0 1.4523.3477 2.8268.9573 4.0418L3.964 10.71z"/>
            <path fill="#4285F4" d="M9 3.5795c1.3214 0 2.5077.4541 3.4405 1.346l2.5813-2.5814C13.4632.8918 11.4259 0 9 0 5.4818 0 2.4382 2.0168.9573 4.9582L3.964 7.29C4.6718 5.1627 6.6559 3.5795 9 3.5795z"/>
        </svg>
        Daftar dengan Google
    </a>
</x-guest-layout>
