<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    @include('partials.head')
</head>
<body class="min-h-screen bg-zinc-100 dark:bg-zinc-800 antialiased">
@php
    $user = auth()->user();
    $initials = collect(explode(' ', trim($user?->name ?? '')))
        ->filter()
        ->take(2)
        ->map(fn ($word) => \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($word, 0, 1)))
        ->implode('');

    // Liens de navigation : une seule source pour l'en-tête (desktop) et la sidebar (mobile)
    $links = [
        ['label' => 'Toutes les demandes',     'route' => route('kanban')],
        ['label' => 'Retour & Retractations',  'route' => route('kanban.retour.retractation')],
        ['label' => "Changement d'adresse",    'route' => route('kanban.changement.adresse')],
        ['label' => 'Invertion de colis',      'route' => route('kanban.invertion.colis')],
        ['label' => 'Tickets redondants',      'route' => route('tiket.redondant')],
    ];
@endphp

<flux:header class="sticky top-0 z-20 h-14 gap-1 border-b border-zinc-200 bg-zinc-50/90 backdrop-blur dark:border-zinc-700 dark:bg-zinc-900/90">
    <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

    {{-- Logo texte « CosmIA » --}}
    <a href="{{ route('kanban') }}" wire:navigate aria-label="CosmIA" class="mr-2 inline-flex items-center text-lg font-extrabold tracking-tight text-zinc-900 dark:text-white max-lg:hidden">
        <span class="text-amber-500">Cosm</span><span>IA</span>
    </a>

    <flux:separator vertical class="mx-2 my-3 max-lg:hidden" />

    <flux:navbar class="-mb-px max-lg:hidden">
        @can('manage-access')
            <flux:navbar.item href="{{ route('dashboard') }}" wire:navigate>Dashboard</flux:navbar.item>
        @endcan

        @foreach ($links as $link)
            <flux:navbar.item href="{{ $link['route'] }}" wire:navigate>{{ $link['label'] }}</flux:navbar.item>
        @endforeach
    </flux:navbar>

    <flux:spacer />

    @auth
        @can('manage-access')
            <flux:dropdown position="bottom" align="end">
                <flux:navbar.item icon:trailing="chevron-down" class="max-sm:hidden">Accès & Sécurité</flux:navbar.item>

                <flux:navmenu>
                    <flux:navmenu.item href="{{ route('users.list') }}" wire:navigate>
                        Utilisateurs
                    </flux:navmenu.item>

                    @can('create-user')
                        <flux:navmenu.item href="{{ route('users.create') }}" wire:navigate>
                            Ajouter un utilisateur
                        </flux:navmenu.item>
                    @endcan
                </flux:navmenu>
            </flux:dropdown>

            <flux:separator vertical class="mx-2 my-3 max-sm:hidden" />
        @endcan

        <flux:radio.group x-data variant="segmented" size="sm" x-model="$flux.appearance" class="max-sm:hidden">
            <flux:radio value="light" icon="sun" />
            <flux:radio value="dark" icon="moon" />
            <flux:radio value="system" icon="computer-desktop" />
        </flux:radio.group>

        <flux:separator vertical class="mx-2 my-3" />

        <flux:dropdown position="bottom" align="end">
            <flux:profile
                :initials="$initials"
                :name="$user->name"
                icon-trailing="chevron-down"
                class="max-lg:[&_[data-flux-profile-name]]:hidden"
            />

            <flux:menu class="min-w-56">
                <div class="flex items-center gap-3 px-2 py-2">
                    <flux:avatar :name="$user->name" :initials="$initials" size="sm" />
                    <div class="grid text-start leading-tight">
                        <span class="truncate text-sm font-semibold">{{ $user->name }}</span>
                        <span class="truncate text-xs text-zinc-500 dark:text-zinc-400">{{ $user->email }}</span>
                    </div>
                </div>

                <flux:menu.separator />

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <flux:menu.item as="button" type="submit" class="w-full">
                        {{ __('Log out') }}
                    </flux:menu.item>
                </form>
            </flux:menu>
        </flux:dropdown>
    @endauth
</flux:header>

<flux:sidebar sticky collapsible="mobile" class="border-r border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900 lg:hidden">
    <flux:sidebar.header>
        {{-- Même logo que l'en-tête --}}
        <a href="{{ route('kanban') }}" wire:navigate aria-label="CosmIA" class="inline-flex items-center text-lg font-extrabold tracking-tight text-zinc-900 dark:text-white">
            <span class="text-amber-500">Cosm</span><span>IA</span>
        </a>

        <flux:sidebar.collapse class="in-data-flux-sidebar-on-desktop:not-in-data-flux-sidebar-collapsed-desktop:-mr-2" />
    </flux:sidebar.header>

    <flux:sidebar.nav>
        @can('manage-access')
            <flux:sidebar.item href="{{ route('dashboard') }}" wire:navigate>Dashboard</flux:sidebar.item>
        @endcan

        @foreach ($links as $link)
            <flux:sidebar.item href="{{ $link['route'] }}" wire:navigate>{{ $link['label'] }}</flux:sidebar.item>
        @endforeach
    </flux:sidebar.nav>

    @can('manage-access')
        <flux:sidebar.group expandable heading="Accès & Sécurité" class="grid">
            <flux:sidebar.item href="{{ route('users.list') }}" wire:navigate>Utilisateurs</flux:sidebar.item>

            @can('create-user')
                <flux:sidebar.item href="{{ route('users.create') }}" wire:navigate>
                    Ajouter un utilisateur
                </flux:sidebar.item>
            @endcan
        </flux:sidebar.group>
    @endcan

    <flux:sidebar.spacer />

    {{-- Thème : masqué dans l'en-tête sur mobile, donc disponible ici --}}
    <div class="px-2 sm:hidden">
        <flux:radio.group x-data variant="segmented" size="sm" x-model="$flux.appearance">
            <flux:radio value="light" icon="sun" />
            <flux:radio value="dark" icon="moon" />
            <flux:radio value="system" icon="computer-desktop" />
        </flux:radio.group>
    </div>

    <flux:sidebar.nav>
        <flux:sidebar.item href="#">Settings</flux:sidebar.item>
    </flux:sidebar.nav>

    @auth
        <flux:separator />

        <div class="flex items-center gap-3 px-2 py-2">
            <flux:avatar :name="$user->name" :initials="$initials" size="sm" />
            <div class="grid text-start leading-tight">
                <span class="truncate text-sm font-semibold">{{ $user->name }}</span>
                <span class="truncate text-xs text-zinc-500 dark:text-zinc-400">{{ $user->email }}</span>
            </div>
        </div>
    @endauth
</flux:sidebar>

{{ $slot }}
@persist('toast')
<flux:toast position="top end" />
@endpersist
@fluxScripts
</body>
</html>
