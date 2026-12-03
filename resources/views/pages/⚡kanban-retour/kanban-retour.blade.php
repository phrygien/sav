<div wire:init="loadData">
    @php
        $isAdmin  = $this->allowedProjectIds === null;
        $segments = ($isAdmin ? ['all' => 'Tous'] : [])
        + collect($projects)->mapWithKeys(fn ($p) => [$p['id'] => $p['name']])->all();

        // Couleurs d'accent par statut (classes littérales pour que Tailwind les détecte)
        $themes = [
        'green'   => ['accent' => 'text-emerald-600 dark:text-emerald-400', 'dot' => 'bg-emerald-400'],
        'blue'    => ['accent' => 'text-sky-600 dark:text-sky-400',         'dot' => 'bg-sky-400'],
        'orange'  => ['accent' => 'text-orange-600 dark:text-orange-400',   'dot' => 'bg-orange-400'],
        'default' => ['accent' => 'text-purple-600 dark:text-purple-400',   'dot' => 'bg-purple-400'],
        ];

        $users     = $this->users;
        $meId      = $this->meId;
        $canTake   = $ready && $meId !== null && isset($users[$meId]); // seuls les utilisateurs treating = 1
        $canAssign = $this->canAssign;                                  // super_admin / admin uniquement

        $maxAvatars = 4;

        // Libellé de la catégorie sélectionnée (affiché dans le bouton du dropdown)
        $hasLabel     = $labelId !== null && $labelId !== '' && isset($this::LABELS[$labelId]);
        $currentLabel = $hasLabel ? $this::LABELS[$labelId] : __('Toutes catégories');
    @endphp

    @if ($isAdmin)
        <livewire:distribution />
    @endif

    {{-- Deux panneaux compacts : Équipe (gauche) + Filtres (droite). Empilés sur mobile, côte à côte à partir de lg --}}
    <div class="mb-3 grid items-stretch gap-3 lg:grid-cols-[auto_minmax(0,1fr)]">

        {{-- ============ PANNEAU ÉQUIPE ============ --}}
        <div class="flex flex-col rounded-xl border border-zinc-200/70 bg-zinc-50 px-[3px] pb-[3px] dark:border-zinc-700/50 dark:bg-zinc-900/60">
            {{-- En-tête sur une ligne : titre à gauche, compteur à droite --}}
            <div class="flex items-center justify-between gap-3 px-3 py-1.5">
                <span class="text-[11px] font-semibold uppercase tracking-wide text-purple-600 dark:text-purple-400">{{ __('Equipe') }}</span>

                @if ($ready)
                    <span class="text-[11px] leading-none text-zinc-500 dark:text-zinc-400">
                        {{ count($users) }} {{ count($users) > 1 ? __('membres') : __('membre') }}
                    </span>
                @else
                    <div class="h-2.5 w-14 animate-pulse rounded bg-zinc-200 dark:bg-zinc-700"></div>
                @endif
            </div>

            {{-- Carte blanche : avatars + mes tickets --}}
            <div class="flex flex-1 items-center gap-3 rounded-lg border border-zinc-300/70 bg-white px-3 py-2 dark:border-zinc-700 dark:bg-zinc-800">
                @if ($ready)
                    <flux:avatar.group class="**:ring-white dark:**:ring-zinc-800">
                        @foreach (collect($users)->take($maxAvatars) as $uid => $uname)
                            <flux:avatar size="xs" tooltip :name="$uname" :color="$this->colorForName($uname)" />
                        @endforeach

                        @if (count($users) > $maxAvatars)
                            <flux:avatar size="xs">{{ count($users) - $maxAvatars }}+</flux:avatar>
                        @endif
                    </flux:avatar.group>
                @else
                    {{-- Squelette avatars --}}
                    <div class="flex -space-x-2 animate-pulse">
                        <div class="size-6 rounded-full bg-zinc-200 ring-2 ring-white dark:bg-zinc-700 dark:ring-zinc-800"></div>
                        <div class="size-6 rounded-full bg-zinc-200 ring-2 ring-white dark:bg-zinc-700 dark:ring-zinc-800"></div>
                        <div class="size-6 rounded-full bg-zinc-200 ring-2 ring-white dark:bg-zinc-700 dark:ring-zinc-800"></div>
                    </div>
                @endif

                <flux:separator vertical class="my-0.5" />

                <flux:button
                    wire:click="toggleMine"
                    :variant="$mine ? 'primary' : 'outline'"
                    icon="user"
                    size="sm"
                    class="whitespace-nowrap"
                    :disabled="! $ready"
                >
                    {{ __('Mes tickets') }}

                    {{-- Total des tickets assignés à l'utilisateur (tous statuts, projet affiché) --}}
                    @if ($ready && $mineCount !== null)
                        <span class="ml-1.5 inline-flex min-w-5 items-center justify-center rounded-full bg-black/10 px-1.5 text-[11px] font-semibold leading-5 dark:bg-white/20">
                            {{ number_format($mineCount, 0, ',', ' ') }}
                        </span>
                    @endif
                </flux:button>
            </div>
        </div>

        {{-- ============ PANNEAU FILTRES ============ --}}
        <div class="flex min-w-0 flex-col rounded-xl border border-zinc-200/70 bg-zinc-50 px-[3px] pb-[3px] dark:border-zinc-700/50 dark:bg-zinc-900/60">
            {{-- En-tête sur une ligne --}}
            <div class="flex items-center px-3 py-1.5">
                <span class="text-[11px] font-semibold uppercase tracking-wide text-purple-600 dark:text-purple-400">{{ __('Filtres') }}</span>
            </div>

            {{-- Carte blanche : catégorie + recherche (extensible) à gauche, segmenté projet poussé à droite --}}
            <div class="flex flex-1 flex-col gap-2 rounded-lg border border-zinc-300/70 bg-white px-3 py-2 dark:border-zinc-700 dark:bg-zinc-800 sm:flex-row sm:items-center sm:gap-3">
                <div class="flex w-full min-w-0 gap-2 sm:flex-1">
                    {{-- Catégorie : dropdown Flux (gratuit) avec radios, remplace le select natif --}}
                    {{-- Largeur augmentée : sm:w-52 -> sm:w-96 (24rem) --}}
                    <flux:dropdown position="bottom" align="start" class="flex-1 sm:w-96 sm:flex-none">
                        <flux:button
                            size="sm"
                            variant="outline"
                            icon:trailing="chevron-up-down"
                            disabled
                            class="w-full justify-between {{ $hasLabel ? '' : 'text-zinc-500! dark:text-zinc-400!' }}"
                        >
                            <span class="truncate">{{ $currentLabel }}</span>
                        </flux:button>

                        <flux:menu class="max-h-80 min-w-96 overflow-y-auto">
                            <flux:menu.radio.group wire:model.live="labelId">
                                <flux:menu.radio value="">{{ __('Toutes catégories') }}</flux:menu.radio>
                                @foreach ($this::LABELS as $id => $name)
                                    <flux:menu.radio value="{{ $id }}">{{ $name }}</flux:menu.radio>
                                @endforeach
                            </flux:menu.radio.group>
                        </flux:menu>
                    </flux:dropdown>

                    {{-- La recherche occupe tout l'espace restant --}}
                    <flux:input
                        wire:model.live.debounce.400ms="search"
                        icon="magnifying-glass"
                        placeholder="Rechercher..."
                        size="sm"
                        class="min-w-0 flex-1 sm:min-w-56"
                    />
                </div>

                {{-- Segmenté par projet, aligné à droite (masqué pour un non-admin avec un seul projet) --}}
                @if (! $ready)
                    @if ($isAdmin)
                        <div class="h-8 w-full animate-pulse rounded-lg bg-zinc-100 dark:bg-zinc-700 sm:ml-auto sm:w-72"></div>
                    @endif
                @elseif ($isAdmin || count($segments) > 1)
                    <div class="flex w-full min-w-0 items-center gap-0.5 overflow-x-auto rounded-lg bg-zinc-100 p-0.5 dark:bg-zinc-700/60 sm:ml-auto sm:w-auto sm:shrink-0">
                        @foreach ($segments as $id => $label)
                            <button
                                type="button"
                                wire:key="seg-{{ $id }}"
                                wire:click="setProject('{{ $id }}')"
                                class="flex-1 whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium transition-colors sm:flex-none
                                    {{ (string) $projectId === (string) $id
                                        ? 'bg-white text-zinc-800 shadow-sm dark:bg-zinc-600 dark:text-white'
                                        : 'text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-300' }}"
                            >
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Erreur de lecture des projets affectés / aucun projet (uniquement après le chargement) --}}
    @if ($ready)
        @if ($this->projectsError)
            <flux:callout
                class="mb-3"
                variant="danger"
                icon="exclamation-circle"
                :heading="__('Impossible de lire vos projets')"
                :text="$this->projectsError"
            />
        @elseif (! $isAdmin && empty($projects))
            <flux:callout
                class="mb-3"
                icon="information-circle"
                :heading="__('Aucun projet ne vous est affecté.')"
                :text="__('Contactez un administrateur pour accéder aux tickets.')"
            />
        @endif
    @endif

    {{-- Board : drag & drop Alpine --}}
    <div
        x-data="{ dragging: null, from: null, over: null, notice: null, timer: null }"
        @ticket-moved.window="
            notice = $event.detail.message;
            clearTimeout(timer);
            timer = setTimeout(() => notice = null, 2500);
        "
    >
        {{-- Barre de statut du drag & drop / assignation --}}
        <div class="mb-1.5 flex h-5 items-center text-xs" aria-live="polite">
            {{-- 1. Pendant le drag --}}
            <div x-show="dragging !== null" x-cloak class="flex items-center gap-1.5 text-zinc-500 dark:text-zinc-400">
                <flux:icon.arrows-right-left variant="micro" class="size-3.5" />
                <span>{{ __('Déposez le ticket dans une colonne pour changer son statut') }}</span>
            </div>

            {{-- 2. Pendant l'appel API --}}
            <div
                wire:loading.flex
                wire:target="moveTicket,assignTicket,takeTicket"
                class="items-center gap-1.5 text-blue-600 dark:text-blue-400"
            >
                <flux:icon.loading variant="micro" class="size-3.5" />
                <span>{{ __('Mise à jour en cours…') }}</span>
            </div>

            {{-- 3. Confirmation après succès --}}
            <div
                x-show="notice && dragging === null"
                x-cloak
                x-transition.opacity
                wire:loading.remove
                wire:target="moveTicket,assignTicket,takeTicket"
                class="flex items-center gap-1.5 text-green-600 dark:text-green-400"
            >
                <flux:icon.check-circle variant="micro" class="size-3.5" />
                <span x-text="notice"></span>
            </div>
        </div>

        {{-- Scroll horizontal (mobile) uniquement --}}
        <div
            wire:loading.class="opacity-50"
            wire:target="setProject,labelId,search,toggleMine,filterByUser"
            class="snap-x snap-mandatory overflow-x-auto pb-2 transition-opacity sm:snap-none"
        >
            {{-- Hauteur fixe : ce sont les colonnes qui scrollent, pas la page --}}
            <div class="flex h-[calc(100dvh-14rem)] min-h-80 w-max gap-12 sm:w-full">
                @foreach ($this::STATUSES as $status => $meta)
                    @php
                        $column    = $columns[$status] ?? ['tickets' => [], 'page' => 1, 'lastPage' => 1, 'total' => 0, 'error' => null];
                        $remaining = max($column['total'] - count($column['tickets']), 0);
                        $hasMore   = $remaining > 0 && ! $column['error'] && $column['page'] < $column['lastPage'];
                        $haystack  = \Illuminate\Support\Str::slug($status . ' ' . ($meta['title'] ?? ''));
                        $theme     = $themes[match (true) {
                        str_contains($haystack, 'clotur')  => 'green',
                        str_contains($haystack, 'cours')   => 'blue',
                        str_contains($haystack, 'attente') => 'orange',
                        default                            => 'default',
                        }];
                    @endphp

                    <div wire:key="col-{{ $status }}" class="h-full w-[80vw] max-w-72 shrink-0 snap-start sm:min-w-64 sm:max-w-none sm:flex-1">
                        {{-- Zone de dépôt : panneau gris clair (en-tête + carte blanche contenant la liste) --}}
                        <div
                            class="flex h-full flex-col rounded-xl border border-zinc-200/70 bg-zinc-50 px-[3px] pb-[3px] transition-colors dark:border-zinc-700/50 dark:bg-zinc-900/60"
                            :class="over === '{{ $status }}' && from !== '{{ $status }}' && 'ring-2 ring-blue-400/60'"
                            @dragover.prevent="over = '{{ $status }}'"
                            @dragleave="if (! $el.contains($event.relatedTarget)) over = null"
                            @drop.prevent="
                                if (dragging !== null && from !== '{{ $status }}') {
                                    $wire.moveTicket(dragging, '{{ $status }}')
                                }
                                dragging = null; from = null; over = null
                            "
                        >
                            {{-- En-tête de colonne (fixe, sur une ligne) : pastille + titre à gauche, compteur à droite --}}
                            <div class="flex shrink-0 items-center justify-between gap-2 px-3 py-1.5">
                                <div class="flex min-w-0 items-center gap-1.5 text-xs font-semibold {{ $theme['accent'] }}">
                                    <span class="size-1.5 shrink-0 rounded-full {{ $theme['dot'] }}"></span>
                                    <span class="truncate">{{ $meta['title'] }}</span>
                                </div>

                                @if ($ready)
                                    <span class="shrink-0 rounded-md bg-zinc-200/70 px-1.5 py-0.5 text-[11px] font-medium leading-none tabular-nums text-zinc-600 dark:bg-zinc-700/70 dark:text-zinc-300" title="{{ $column['total'] > 1 ? __('tickets') : __('ticket') }}">
                                        {{ number_format($column['total'], 0, ',', ' ') }}
                                    </span>
                                @else
                                    <div class="h-4 w-6 animate-pulse rounded bg-zinc-200 dark:bg-zinc-700"></div>
                                @endif
                            </div>

                            {{-- Carte blanche : liste scrollable (espace entre cards : gap-5) --}}
                            <div class="flex min-h-16 flex-1 flex-col gap-5 overflow-y-auto overscroll-contain rounded-lg border border-zinc-300/70 bg-white p-2 [scrollbar-width:thin] dark:border-zinc-700 dark:bg-zinc-800">
                                @if (! $ready)
                                    {{-- Squelettes de cartes pendant le chargement initial (4 par statut) --}}
                                    @foreach (range(1, 4) as $i)
                                        <div wire:key="skeleton-{{ $status }}-{{ $i }}" class="shrink-0 animate-pulse rounded-lg border border-zinc-200/70 bg-zinc-50 px-[3px] pb-[3px] dark:border-zinc-700/50 dark:bg-zinc-900/60">
                                            <div class="flex items-center justify-between px-2 py-1">
                                                <div class="h-2.5 w-2/3 rounded bg-zinc-200 dark:bg-zinc-700"></div>
                                            </div>
                                            <div class="flex items-center justify-between gap-3 rounded-md border border-zinc-300/70 bg-white px-2 py-1.5 dark:border-zinc-700 dark:bg-zinc-800">
                                                <div class="w-3/5 space-y-1">
                                                    <div class="h-2.5 w-full rounded bg-zinc-200 dark:bg-zinc-700"></div>
                                                    <div class="h-2.5 w-1/2 rounded bg-zinc-200 dark:bg-zinc-700"></div>
                                                </div>
                                                <div class="h-5 w-5 rounded-md bg-zinc-200 dark:bg-zinc-700"></div>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    @if ($column['error'])
                                        <flux:callout variant="danger" icon="exclamation-circle" :heading="$column['error']" />
                                    @elseif (empty($column['tickets']))
                                        <flux:text class="py-4 text-center text-xs">{{ __('Aucun ticket') }}</flux:text>
                                    @endif

                                    @foreach ($column['tickets'] as $card)
                                        @php
                                            // Assigné : id renvoyé par l'API ; le nom est retrouvé dans la liste des utilisateurs
                                            $assigneeId   = isset($card['assignee_id']) ? (int) $card['assignee_id'] : null;
                                            $assigneeName = $card['assignee'] ?? ($assigneeId ? ($users[$assigneeId] ?? null) : null);
                                            $isMine       = $meId !== null && $assigneeId === $meId;

                                            // Email du client (adapter le nom du champ selon l'API)
                                            $clientEmail  = $card['client_email'] ?? $card['email'] ?? null;

                                            $title = $card['label'] ?: $card['num'];
                                            // En-tête : uniquement la référence du ticket (si une catégorie sert de titre)
                                            $ref   = $card['label'] ? $card['num'] : '';

                                            // Corps : numéro de commande + date
                                            $details = collect([
                                                $card['order'] ? __('Cmd') . ' ' . $card['order'] : null,
                                                $card['date'] ? $card['date'] . ($card['time'] ? ' ' . $card['time'] : '') : null,
                                            ])->filter()->implode(' • ');
                                        @endphp

                                        {{-- Panneau gris clair (cliquable + draggable) : en-tête + carte blanche --}}
                                        <div
                                            wire:key="card-{{ $card['id'] }}"
                                            draggable="true"
                                            role="link"
                                            tabindex="0"
                                            @click="Livewire.navigate('{{ route('kanban.details', ['ticket' => $card['id']]) }}')"
                                            @keydown.enter="Livewire.navigate('{{ route('kanban.details', ['ticket' => $card['id']]) }}')"
                                            @dragstart="
                                                dragging = @js($card['id']);
                                                from = '{{ $status }}';
                                                $event.dataTransfer.effectAllowed = 'move';
                                                $event.dataTransfer.setData('text/plain', String(dragging));
                                            "
                                            @dragend="dragging = null; from = null; over = null"
                                            :class="dragging === @js($card['id']) && 'opacity-40'"
                                            class="group shrink-0 cursor-pointer rounded-lg border border-zinc-200/70 bg-zinc-50 px-[3px] pb-[3px] transition focus-visible:outline-2 focus-visible:outline-blue-500 active:cursor-grabbing dark:border-zinc-700/50 dark:bg-zinc-900/60"
                                        >
                                            {{-- EN-TÊTE (1 ligne) : catégorie • référence, badges à droite --}}
                                            <div class="flex items-center justify-between gap-2 px-3 py-1.5">
                                                <div class="flex min-w-0 flex-1 items-baseline gap-1.5" title="{{ $title }}{{ $ref !== '' ? ' • ' . $ref : '' }}">
                                                    <span class="max-w-[55%] shrink-0 truncate text-[11px] font-semibold uppercase tracking-wide {{ $theme['accent'] }}">{{ $title }}</span>

                                                    @if ($ref !== '')
                                                        <span class="min-w-0 truncate text-[10px] leading-none text-zinc-400 dark:text-zinc-500">{{ $ref }}</span>
                                                    @endif
                                                </div>

                                                @if ($card['attention'] || ($projectId === 'all' && $card['project']))
                                                    <div class="flex shrink-0 items-center justify-end gap-1">
                                                        @if ($card['attention'])
                                                            <flux:badge color="amber" size="sm" icon="chat-bubble-left-ellipsis" inset="top bottom" class="text-[10px]!">
                                                                {{ __('Client a répondu') }}
                                                            </flux:badge>
                                                        @endif

                                                        @if ($projectId === 'all' && $card['project'])
                                                            <flux:badge color="zinc" size="sm" inset="top bottom" class="text-[10px]!">{{ $card['project'] }}</flux:badge>
                                                        @endif
                                                    </div>
                                                @endif
                                            </div>

                                            {{-- CORPS : sujet + client + email + commande/date à gauche, actions à droite --}}
                                            <div class="flex items-center justify-between gap-2 rounded-md border border-zinc-300/70 bg-white px-3 py-2.5 transition group-hover:border-zinc-400/70 dark:border-zinc-700 dark:bg-zinc-800 dark:group-hover:border-zinc-600">
                                                <div class="min-w-0 flex-1">
                                                    <flux:heading class="m-0! truncate text-[13px]! font-medium! leading-tight! text-zinc-900! dark:text-white!" title="{{ $card['subject'] }}">{{ $card['subject'] ?: __('(sans objet)') }}</flux:heading>

                                                    @if ($card['client'])
                                                        <flux:text class="m-0! mt-0.5! truncate text-[11px] leading-tight! text-zinc-500! dark:text-zinc-400!" title="{{ $card['client'] }}">{{ $card['client'] }}</flux:text>
                                                    @endif

                                                    @if ($clientEmail)
                                                        <flux:text class="m-0! truncate text-[10px] leading-tight! text-zinc-400! dark:text-zinc-500!" title="{{ $clientEmail }}">{{ $clientEmail }}</flux:text>
                                                    @endif

                                                    @if ($details !== '')
                                                        <div class="mt-1.5 flex min-w-0 items-center gap-1.5 text-[11px] leading-tight" title="{{ $details }}">
                                                            @if ($card['order'])
                                                                <span class="shrink-0 font-semibold text-zinc-700 dark:text-zinc-200">{{ __('Cmd') }} {{ $card['order'] }}</span>
                                                            @endif

                                                            @if ($card['order'] && $card['date'])
                                                                <span class="shrink-0 text-zinc-400 dark:text-zinc-500">•</span>
                                                            @endif

                                                            @if ($card['date'])
                                                                <span class="min-w-0 truncate font-medium text-zinc-600 dark:text-zinc-300">{{ $card['date'] }}{{ $card['time'] ? ' ' . $card['time'] : '' }}</span>
                                                            @endif
                                                        </div>
                                                    @endif
                                                </div>

                                                {{-- .stop : évite de déclencher la navigation de la carte --}}
                                                <div class="flex shrink-0 items-center gap-1" @click.stop @keydown.enter.stop @keydown.space.stop draggable="false">
                                                    @if ($assigneeName)
                                                        {{-- Le nom complet s'affiche au survol (infobulle) --}}
                                                        <flux:avatar
                                                            size="xs"
                                                            tooltip="{{ __('Assigné à :name', ['name' => $assigneeName]) }}"
                                                            :name="$assigneeName"
                                                            :color="$this->colorForName($assigneeName)"
                                                        />
                                                    @endif

                                                    {{-- Prendre le ticket (se l'assigner) : icône seule, infobulle --}}
                                                    @if ($canTake)
                                                        <flux:button
                                                            wire:key="take-{{ $card['id'] }}"
                                                            wire:click="takeTicket('{{ $card['id'] }}')"
                                                            size="xs"
                                                            variant="outline"
                                                            :icon="$isMine ? 'check-circle' : 'hand-raised'"
                                                            :disabled="$isMine"
                                                            tooltip="{{ $isMine ? __('Pris') : __('Prendre') }}"
                                                            aria-label="{{ __('Prendre le ticket') }}"
                                                            class="{{ $theme['accent'] }}!"
                                                        />
                                                    @endif

                                                    {{-- Assigner à quelqu'un : super_admin / admin uniquement --}}
                                                    @if ($canAssign)
                                                        <flux:dropdown position="bottom" align="end">
                                                            <flux:button
                                                                size="xs"
                                                                variant="outline"
                                                                icon="user-plus"
                                                                tooltip="{{ __('Assigner') }}"
                                                                aria-label="{{ __('Assigner le ticket') }}"
                                                                class="{{ $theme['accent'] }}!"
                                                            />

                                                            <flux:menu>
                                                                <flux:menu.group heading="{{ __('Assigner à') }}">
                                                                    @forelse ($users as $userId => $userName)
                                                                        <flux:menu.item
                                                                            wire:key="assign-{{ $card['id'] }}-{{ $userId }}"
                                                                            wire:click="assignTicket('{{ $card['id'] }}', {{ $userId }})"
                                                                            :icon="$assigneeId === $userId ? 'check' : null"
                                                                        >
                                                                            {{ $userName }}
                                                                        </flux:menu.item>
                                                                    @empty
                                                                        <flux:menu.item disabled>{{ __('Aucun utilisateur disponible') }}</flux:menu.item>
                                                                    @endforelse
                                                                </flux:menu.group>
                                                            </flux:menu>
                                                        </flux:dropdown>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach

                                    {{-- Sentinelle du scroll infini --}}
                                    @if ($hasMore)
                                        <div
                                            wire:key="sentinel-{{ $status }}-{{ count($column['tickets']) }}"
                                            x-intersect.margin.200px="$wire.loadMore('{{ $status }}')"
                                            class="flex shrink-0 items-center justify-center gap-1.5 py-2 text-[11px] text-zinc-500 dark:text-zinc-400"
                                        >
                                            <flux:icon.loading variant="micro" class="size-3.5" />
                                            <span>{{ __('Chargement…') }}</span>
                                        </div>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
