{{-- Skeleton du détail ticket : même structure que tabs-nav + tab-description.
     Textes et boutons réels, seules les données API sont en skeleton. --}}
@php
    // Mêmes classes que tab-description (si tu modifies le style là-bas, répercute ici)
    $card      = 'overflow-hidden rounded-2xl border border-zinc-200 bg-zinc-50 dark:border-white/10 dark:bg-zinc-900';
    $cardHead  = 'px-4 py-3';
    $cardTitle = 'text-sm font-semibold text-zinc-900 dark:text-white';
    $cardDesc  = 'mt-0.5 text-xs text-zinc-500 dark:text-zinc-400';
    $panel     = 'mx-1 mb-1 overflow-hidden rounded-xl border border-zinc-300/70 bg-white dark:border-white/10 dark:bg-zinc-800';
    $divide    = 'divide-y divide-zinc-200/70 dark:divide-white/10';
    $row       = 'flex items-center justify-between gap-3 px-4 py-2.5';
    $label     = 'text-xs text-zinc-500 dark:text-zinc-400';

    $ui = [
        'active' => 'bg-zinc-100 text-zinc-900 dark:bg-white/10 dark:text-white',
        'idle'   => 'text-zinc-600 dark:text-zinc-400',
    ];
@endphp

<flux:skeleton.group animate="shimmer" class="space-y-6">

    {{-- Bouton « Tickets associés » (drawer) --}}
    <div class="flex justify-end">
        <flux:skeleton class="h-9 w-40 rounded-lg" />
    </div>

    <div class="flex flex-col gap-6 sm:flex-row sm:items-start">

        {{-- ───────────── Navigation des onglets ───────────── --}}
        <div>
            {{-- Mobile : select --}}
            <div class="relative sm:hidden">
                <select
                    disabled
                    aria-label="Sélectionner un onglet"
                    class="w-full appearance-none rounded-lg border border-zinc-200 bg-white py-2.5 pl-3 pr-9 text-sm font-medium text-zinc-900 opacity-70 dark:border-white/10 dark:bg-zinc-900 dark:text-white"
                >
                    <option>{{ __('Ticket') }}</option>
                </select>
            </div>

            {{-- Desktop : liste verticale --}}
            <nav class="hidden sm:sticky sm:top-4 sm:block sm:w-52 sm:shrink-0 lg:w-60" aria-label="Onglets">
                <div class="flex flex-col gap-1">
                    {{-- Onglet actif : « Ticket - N° » (le numéro est en skeleton) --}}
                    <div class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-sm font-medium {{ $ui['active'] }}">
                        <span class="shrink-0">Ticket -</span>
                        <flux:skeleton class="h-4 w-20 rounded" />
                    </div>

                    {{-- Conversation (le compteur est en skeleton) --}}
                    <div class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-sm font-medium {{ $ui['idle'] }}">
                        <span class="shrink-0">Conversation</span>
                        <flux:skeleton class="h-4 w-6 rounded" />
                    </div>

                    <div class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-sm font-medium {{ $ui['idle'] }}">
                        <span class="min-w-0 flex-1 truncate">Historique d'actions</span>
                    </div>
                </div>
            </nav>
        </div>

        {{-- ───────────── Contenu : onglet « Ticket » ───────────── --}}
        <div class="min-w-0 flex-1">
            <div class="space-y-4">

                {{-- En-tête compact --}}
                <div class="{{ $card }} p-1">
                    <div class="flex flex-col gap-3 rounded-xl border border-zinc-300/70 bg-white px-4 py-3 lg:flex-row lg:items-center lg:justify-between dark:border-white/10 dark:bg-zinc-800">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <flux:skeleton class="h-5 w-20 rounded-full" />
                                <flux:skeleton class="h-4 w-16 rounded" />
                                <flux:skeleton class="h-4 w-40 rounded" />
                            </div>

                            <flux:skeleton class="mt-2 h-6 w-3/4 rounded-md" />
                        </div>

                        <div class="flex shrink-0 flex-wrap items-center gap-2">
                            <flux:button variant="primary" icon="paper-airplane" disabled>{{ __('Répondre') }}</flux:button>
                            <flux:button icon="pencil-square" disabled>{{ __('Note') }}</flux:button>
                            {{-- Libellé du prochain statut : dépend du ticket --}}
                            <flux:skeleton class="h-10 w-40 rounded-lg" />
                        </div>
                    </div>
                </div>

                {{-- Grille : infos (1/3) · travail (2/3) --}}
                <div class="grid items-start gap-4 xl:grid-cols-3">

                    {{-- ===== Colonne gauche ===== --}}
                    <div class="min-w-0 space-y-4">

                        {{-- Contact & références --}}
                        <div class="{{ $card }}">
                            <div class="{{ $cardHead }}">
                                <div class="{{ $cardTitle }}">{{ __('Contact & références') }}</div>
                                <div class="{{ $cardDesc }}">{{ __('Client à l\'origine du ticket et numéros utiles.') }}</div>
                            </div>

                            <dl class="{{ $panel }} {{ $divide }}">
                                @foreach ([__('Client') => 'w-28', __('E-mail') => 'w-44', __('Reçu sur') => 'w-40', __('N° ticket') => 'w-24', __('N° commande') => 'w-24'] as $name => $width)
                                    <div class="{{ $row }}">
                                        <dt class="{{ $label }}">{{ $name }}</dt>
                                        <dd><flux:skeleton class="h-4 {{ $width }} rounded" /></dd>
                                    </div>
                                @endforeach
                            </dl>
                        </div>

                        {{-- Progression : étapes réelles, aucune active tant que le statut est inconnu --}}
                        <div class="{{ $card }}">
                            <div class="{{ $cardHead }}">
                                <div class="{{ $cardTitle }}">{{ __('Progression') }}</div>
                                <div class="{{ $cardDesc }}">{{ __('Étape actuelle du traitement.') }}</div>
                            </div>

                            <div class="{{ $panel }} px-4 py-3">
                                <ol class="flex items-start gap-2">
                                    @foreach ($this::STATUSES as $step)
                                        <li class="flex-1">
                                            <span class="block h-1.5 rounded-full bg-zinc-200 dark:bg-white/10"></span>
                                            <span class="mt-1.5 block text-xs text-zinc-400 dark:text-zinc-500">{{ $step['title'] }}</span>
                                        </li>
                                    @endforeach
                                </ol>
                            </div>
                        </div>
                    </div>

                    {{-- ===== Colonne droite ===== --}}
                    <div class="min-w-0 space-y-4 xl:col-span-2">

                        {{-- Résumé --}}
                        <div class="{{ $card }}">
                            <div class="flex items-center justify-between gap-3 {{ $cardHead }}">
                                <div class="min-w-0">
                                    <div class="{{ $cardTitle }}">{{ __('Résumé') }}</div>
                                    <div class="{{ $cardDesc }}">{{ __('Points à traiter pour ce ticket.') }}</div>
                                </div>

                                <flux:skeleton class="h-5 w-6 rounded-full" />
                            </div>

                            <div class="{{ $panel }}">
                                <ul class="min-h-[260px] {{ $divide }}">
                                    @foreach (['w-full', 'w-11/12', 'w-4/5', 'w-2/3'] as $width)
                                        <li class="flex items-start gap-2 px-4 py-2.5">
                                            <flux:skeleton class="mt-0.5 size-4 shrink-0 rounded-full" />
                                            <flux:skeleton.line class="{{ $width }}" />
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                        {{-- Dernier message --}}
                        <div class="{{ $card }}">
                            <div class="flex items-center justify-between gap-3 {{ $cardHead }}">
                                <div class="min-w-0">
                                    <div class="{{ $cardTitle }}">{{ __('Dernier message') }}</div>
                                    <flux:skeleton class="mt-1 h-3 w-32 rounded" />
                                </div>

                                <flux:button size="xs" variant="ghost" icon-trailing="arrow-right" disabled>
                                    {{ __('Tout voir') }}
                                </flux:button>
                            </div>

                            <div class="{{ $panel }}">
                                <div class="space-y-2 px-4 py-3">
                                    <flux:skeleton.line class="w-full" />
                                    <flux:skeleton.line class="w-11/12" />
                                    <flux:skeleton.line class="w-2/3" />
                                </div>
                            </div>
                        </div>

                        {{-- Note interne --}}
                        <div class="{{ $card }}">
                            <div class="{{ $cardHead }}">
                                <div class="{{ $cardTitle }}">{{ __('Note interne') }}</div>
                                <div class="{{ $cardDesc }}">{{ __('Visible uniquement par l\'équipe.') }}</div>
                            </div>

                            <div class="{{ $panel }}">
                                <div class="p-3">
                                    {{-- Éditeur : barre d'outils + zone de saisie (hauteur Jodit = 200) --}}
                                    <div class="overflow-hidden rounded-lg border border-zinc-200 dark:border-white/10">
                                        <div class="flex flex-wrap gap-2 border-b border-zinc-200 p-2 dark:border-white/10">
                                            @foreach (range(1, 8) as $i)
                                                <flux:skeleton class="size-6 rounded" />
                                            @endforeach
                                        </div>
                                        <flux:skeleton class="h-[200px] w-full rounded-none" />
                                    </div>
                                </div>

                                <div class="flex items-center justify-end border-t border-zinc-300/70 px-4 py-2.5 dark:border-white/10">
                                    <flux:button size="sm" variant="outline" color="green" icon="check" disabled>
                                        {{ __('Enregistrer la note') }}
                                    </flux:button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</flux:skeleton.group>
