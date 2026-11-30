<x-layouts::auth :title="__('Log in')">
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('Log in to your account')" :description="__('Enter your email and password below to log in')" />

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <!-- Passkey -->
        <x-passkey-verify />

        <flux:separator :text="__('or')" />

        <form
            method="POST"
            action="{{ route('login.store') }}"
            class="flex flex-col gap-6"
            x-data="{ submitting: false }"
            x-on:submit="submitting = true"
            x-on:pageshow.window="submitting = false"
        >
            @csrf

            <!-- Email Address -->
            <flux:input
                name="email"
                :label="__('Email address')"
                :value="old('email')"
                type="email"
                inputmode="email"
                required
                autofocus
                autocomplete="username"
                autocapitalize="none"
                spellcheck="false"
                placeholder="email@example.com"
                class:input="h-12 text-base"
            />

            <!-- Password -->
            <flux:field>
                <div class="mb-3 flex items-center justify-between">
                    <flux:label>{{ __('Password') }}</flux:label>

                    @if (Route::has('password.request'))
                        <flux:link class="text-sm" :href="route('password.request')" wire:navigate>
                            {{ __('Forgot your password?') }}
                        </flux:link>
                    @endif
                </div>

                <flux:input
                    name="password"
                    type="password"
                    required
                    autocomplete="current-password"
                    :placeholder="__('Password')"
                    viewable
                    class:input="h-12 text-base"
                />

                <flux:error name="password" />
            </flux:field>

            <!-- Remember Me -->
            <flux:checkbox name="remember" :label="__('Remember me')" :checked="old('remember')" />

            <!-- Submit -->
            <flux:button
                variant="primary"
                type="submit"
                class="h-12 w-full text-base"
                data-test="login-button"
                x-bind:disabled="submitting"
            >
                <span x-show="!submitting">{{ __('Log in') }}</span>
                <span x-show="submitting" x-cloak class="inline-flex items-center gap-2">
                    <flux:icon.loading class="size-4" />
                    {{ __('Logging in...') }}
                </span>
            </flux:button>
        </form>

        @if (Route::has('register'))
            <div class="space-x-1 text-sm text-center rtl:space-x-reverse text-zinc-600 dark:text-zinc-400">
                <span>{{ __('Don\'t have an account?') }}</span>
                <flux:link :href="route('register')" wire:navigate>{{ __('Sign up') }}</flux:link>
            </div>
        @endif
    </div>
</x-layouts::auth>
