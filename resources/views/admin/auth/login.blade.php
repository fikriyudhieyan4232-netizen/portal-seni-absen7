<x-layouts.app :title="'Masuk Admin — ' . config('app.name')">

    <section class="max-w-md mx-auto py-gutter-xl lg:py-section-lg px-gutter-md">
        <div class="bg-surface-container-low border border-outline-variant rounded-sm p-gutter-lg lg:p-gutter-xl shadow-sm">

            @if (session('success'))
                <div class="mb-gutter-md p-gutter-md rounded-sm bg-green-container text-on-green-container font-body text-body-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-gutter-md p-gutter-md rounded-sm bg-error-container text-on-error-container font-body text-body-sm">
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="flex flex-col gap-gutter-sm lg:gap-gutter-md mb-gutter-lg lg:mb-gutter-xl">
                <span class="font-body text-label-md text-primary uppercase tracking-widest">Masuk Admin</span>
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface">Portal Administrasi</h2>
                <p class="font-body text-body-md text-on-surface-variant max-w-prose text-pretty">
                    Masuk untuk mengelola konten Institut Seni dan Budaya Nusantara.
                </p>
            </div>

            <form method="POST" action="{{ route('admin.login.post') }}" class="grid gap-gutter-md lg:gap-gutter-lg">
                @csrf

                <div>
                    <label for="email" class="font-body text-label-md text-on-surface mb-gutter-xs block">Email</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        required
                        autocomplete="username"
                        autofocus
                        value="{{ old('email') }}"
                        class="w-full px-gutter-md py-gutter-sm rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors"
                    />
                    @error('email')
                        <p class="mt-gutter-xs font-body text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="font-body text-label-md text-on-surface mb-gutter-xs block">Kata Sandi</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="current-password"
                        class="w-full px-gutter-md py-gutter-sm rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors"
                    />
                    @error('password')
                        <p class="mt-gutter-xs font-body text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-gutter-sm">
                    <input
                        id="remember"
                        name="remember"
                        type="checkbox"
                        class="rounded-sm border border-outline-variant text-primary focus:ring-primary"
                    />
                    <label for="remember" class="font-body text-label-md text-on-surface-variant">Ingat saya</label>
                </div>

                <div class="pt-gutter-sm">
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center gap-gutter-sm w-full bg-primary text-on-primary px-gutter-lg py-gutter-md min-h-[48px] rounded-sm font-body text-label-lg hover:bg-primary-container transition-colors duration-state-change ease-state-change"
                    >
                        Masuk
                        <x-icon name="arrow-right" />
                    </button>
                </div>
            </form>

            <div class="mt-gutter-lg border-t border-outline-variant pt-gutter-md">
                <a
                    href="{{ route('home') }}"
                    class="font-body text-label-sm text-on-surface-variant hover:text-primary underline"
                >
                    Kembali ke situs publik
                </a>
            </div>

        </div>
    </section>

</x-layouts.app>
