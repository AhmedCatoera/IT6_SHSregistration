@php
    $user = auth()->user();
@endphp
<header class="sticky top-0 z-30 flex h-14 shrink-0 items-center justify-between gap-4 border-b border-slate-200/80 bg-white/95 px-4 backdrop-blur sm:px-6">
    <div class="flex min-w-0 flex-1 items-center gap-3">
        <button type="button" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden" @click="sidebarOpen = !sidebarOpen" aria-label="Toggle menu">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
        <div class="min-w-0 truncate text-sm font-semibold text-slate-800 lg:text-base">
            @hasSection('pageTitle')
                @yield('pageTitle')
            @else
                {{ config('app.name') }}
            @endif
        </div>
    </div>

    <div class="flex items-center gap-1 sm:gap-2">
        <div class="relative"
             x-data="{ open: false, unread: 0, items: [] }"
             x-init="
                fetch('{{ route('notifications.poll') }}', { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }})
                  .then(r => r.json()).then(d => { unread = d.unread_count; items = d.items; });
                setInterval(() => {
                  fetch('{{ route('notifications.poll') }}', { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }})
                    .then(r => r.json()).then(d => { unread = d.unread_count; items = d.items; });
                }, 30000);
             ">
            <button type="button" @click="open = !open" class="relative rounded-full p-2 text-slate-600 hover:bg-slate-100" aria-label="Notifications">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                <span x-show="unread > 0" class="absolute right-1 top-1 h-2 w-2 rounded-full bg-red-500 ring-2 ring-white" x-cloak></span>
            </button>
            <div x-show="open" @click.outside="open = false" x-transition
                 class="absolute right-0 z-50 mt-2 w-80 max-w-[calc(100vw-2rem)] rounded-xl border border-slate-200 bg-white shadow-lg"
                 x-cloak>
                <div class="scrollbar-thin max-h-72 overflow-y-auto p-2 text-xs">
                    <template x-if="items.length === 0">
                        <p class="p-3 text-slate-500">No notifications.</p>
                    </template>
                    <template x-for="n in items" :key="n.notification_id">
                        <div class="rounded-lg border-b border-slate-50 p-2 last:border-0" :class="{ 'bg-brand-50/80': !n.is_read }">
                            <p class="text-slate-800" x-text="n.message"></p>
                            <p class="mt-0.5 text-slate-400" x-text="n.created_at"></p>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <div class="hidden h-6 w-px bg-slate-200 sm:block" aria-hidden="true"></div>

        <div class="relative" x-data="{ menu: false }">
            <button type="button" @click="menu = !menu" class="flex max-w-[10rem] items-center gap-2 rounded-lg px-2 py-1.5 text-left text-sm hover:bg-slate-100 sm:max-w-xs">
                <span class="truncate font-medium text-slate-800">{{ $user->username }}</span>
                <span class="shrink-0 rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-semibold uppercase text-slate-600">{{ $user->role }}</span>
            </button>
            <div x-show="menu" @click.outside="menu = false" x-transition x-cloak
                 class="absolute right-0 z-50 mt-1 w-48 rounded-lg border border-slate-200 bg-white py-1 shadow-lg">
                <a href="{{ url('/') }}" class="block px-3 py-2 text-sm text-slate-700 hover:bg-slate-50">Home</a>
                <div class="my-1 border-t border-slate-100"></div>
                <div class="px-2 py-1">
                    <x-confirm-modal title="{{ __('Sign out?') }}" message="{{ __('You will need to sign in again.') }}" :action="route('logout')" method="POST" confirmVariant="primary">
                        <button type="button" class="w-full rounded-lg px-3 py-2 text-left text-sm font-medium text-red-600 hover:bg-red-50">{{ __('Sign out') }}</button>
                    </x-confirm-modal>
                </div>
            </div>
        </div>
    </div>
</header>
