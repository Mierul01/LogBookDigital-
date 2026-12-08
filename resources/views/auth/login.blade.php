<x-layouts.guest title="{{ __('Log in') }}">
    <h1 class="text-2xl font-bold tracking-tight">{{ __('Welcome back') }}</h1>
    <p class="mt-1 text-sm text-zinc-500">{{ __('Sign in to continue your logbook.') }}</p>

    <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
        @csrf

        <x-field name="username" label="{{ __('Matric No. / Username') }}">
            <x-icon-input icon="user" name="username" value="{{ old('username') }}" required autofocus autocomplete="username" placeholder="e.g. A192910" />
        </x-field>

        <x-field name="password" label="{{ __('Password') }}">
            <x-icon-input icon="lock" name="password" type="password" required autocomplete="current-password" placeholder="{{ __('Your password') }}" />
        </x-field>

        <div class="flex items-center justify-between">
            <label class="flex items-center gap-2 text-sm text-zinc-600">
                <input type="checkbox" name="remember" class="h-4 w-4 rounded border-zinc-300 text-brand-600 focus:ring-brand-500">
                {{ __('Remember me') }}
            </label>
            <a href="{{ route('password.request') }}" class="text-sm font-semibold text-brand-600 hover:text-brand-700">{{ __('Forgot password?') }}</a>
        </div>

        <button type="submit" class="btn btn-primary w-full">{{ __('Log in') }}</button>
    </form>

    @if (config('logbook.demo'))
        <div class="mt-8 rounded-xl border border-brand-100 bg-brand-50 px-4 py-3 text-sm text-zinc-700">
            <p class="font-semibold text-brand-800">{{ __('Live demo accounts') }}</p>
            <p class="mt-1">{{ __('Student') }} <b>A192910</b>, {{ __('supervisor') }} <b>dr.aisyah</b>, {{ __('coordinator') }} <b>coordinator</b>. {{ __('Password') }}: <b>password</b></p>
        </div>
    @else
        <p class="mt-8 text-center text-sm text-zinc-500">
            {{ __('No account yet? Ask your Ketua Program (KP) to create one for you.') }}
        </p>
    @endif
</x-layouts.guest>
