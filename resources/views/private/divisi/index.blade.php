@php
    $prefix = auth()->user()?->role === 'staff' ? 'staff' : 'admin';
@endphp

<x-layouts::app :title="__('Kelola Divisi')">
    <div class="flex flex-col gap-6 w-full">
        {{-- Page Header --}}
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
                <flux:heading size="xl" level="1">{{ __('Kelola Divisi') }}</flux:heading>
                <flux:subheading size="lg" class="mt-1">
                    {{ __('Atur daftar divisi yang tampil di website SEMAR RIMBA.') }}
                </flux:subheading>
            </div>

            <flux:button class="cursor-pointer" variant="primary" icon="plus" href="{{ route($prefix . '.divisi.create') }}" wire:navigate>
                {{ __('Tambah Divisi') }}
            </flux:button>
        </div>

        {{-- Toast Flash Messages --}}
        @if (session('status') || session('error'))
            @php
                $toastVariant = session('error') ? 'danger' : 'success';
                $toastText = session('error') ?? session('status');
            @endphp
            <div
                x-data
                x-init="$nextTick(() => Flux.toast({ variant: @js($toastVariant), text: @js($toastText) }))"
                class="hidden"
            ></div>
        @endif

        {{-- Search --}}
        <form
            method="GET"
            action="{{ route($prefix . '.divisi.index') }}"
            x-data="{ submitting: false }"
            @submit="submitting = true"
            class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-3"
        >
            <div class="flex-1 min-w-60 max-w-md">
                <flux:input
                    name="search"
                    :value="$search"
                    icon="magnifying-glass"
                    :placeholder="__('Cari nama divisi...')"
                />
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <flux:button class="cursor-pointer" type="submit" variant="filled" x-bind:disabled="submitting">
                    <span class="inline-flex items-center justify-center gap-2">
                        <flux:icon.arrow-path x-show="submitting" x-cloak class="size-4 animate-spin" />
                        <span>{{ __('Cari') }}</span>
                    </span>
                </flux:button>

                @if ($search !== '')
                    <flux:button
                        class="cursor-pointer"
                        variant="subtle"
                        href="{{ route($prefix . '.divisi.index') }}"
                        wire:navigate
                        x-data="{ loading: false }"
                        @click="loading = true"
                        x-bind:class="{ 'pointer-events-none opacity-60': loading }"
                    >
                        <span class="inline-flex items-center justify-center gap-2">
                            <flux:icon.arrow-path x-show="loading" x-cloak class="size-4 animate-spin" />
                            <span>{{ __('Reset') }}</span>
                        </span>
                    </flux:button>
                @endif
            </div>
        </form>

        {{-- Divisi Table --}}
        <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 overflow-hidden shadow-xs">
            @if ($divisis->isEmpty())
                <div class="py-16 px-6 text-center">
                    <div class="w-12 h-12 rounded-full bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center mx-auto mb-3 text-zinc-400">
                        <flux:icon.squares-2x2 class="size-6" />
                    </div>
                    <flux:heading size="lg">{{ __('Belum Ada Data Divisi') }}</flux:heading>
                    <flux:text class="mt-1 text-sm text-zinc-500 max-w-md mx-auto">
                        {{ __('Tambahkan divisi agar bisa dipilih saat mengelola pengurus dan tampil di halaman publik SEMAR RIMBA.') }}
                    </flux:text>
                    <div class="mt-6">
                        <flux:button class="cursor-pointer" variant="primary" icon="plus" href="{{ route($prefix . '.divisi.create') }}" wire:navigate>
                            {{ __('Tambah Divisi Sekarang') }}
                        </flux:button>
                    </div>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-zinc-50 dark:bg-zinc-800/60 border-b border-zinc-200 dark:border-zinc-700 text-xs text-zinc-500 uppercase tracking-wider font-semibold">
                            <tr>
                                <th scope="col" class="py-3 px-4 w-28">{{ __('Gambar') }}</th>
                                <th scope="col" class="py-3 px-4 min-w-44">{{ __('Nama Divisi') }}</th>
                                <th scope="col" class="py-3 px-4 min-w-60">{{ __('Deskripsi') }}</th>
                                <th scope="col" class="py-3 px-4 w-28 text-center">{{ __('Pengurus') }}</th>
                                <th scope="col" class="py-3 px-4 w-32 text-center">{{ __('Status') }}</th>
                                <th scope="col" class="py-3 px-4 w-24 text-right">{{ __('Aksi') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                            @foreach ($divisis as $divisi)
                                <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/40 transition">
                                    {{-- Gambar --}}
                                    <td class="py-4 px-4">
                                        <div class="w-20 h-14 rounded-lg overflow-hidden bg-zinc-100 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 shadow-2xs">
                                            <img
                                                src="{{ filled($divisi->image_url) ? $divisi->image_url : asset('images/no-image.jpg') }}"
                                                alt="{{ $divisi->nama }}"
                                                class="w-full h-full object-cover object-center"
                                                loading="lazy"
                                            />
                                        </div>
                                    </td>

                                    {{-- Nama Divisi --}}
                                    <td class="py-4 px-4 font-bold text-zinc-900 dark:text-white leading-snug">
                                        {{ $divisi->nama }}
                                    </td>

                                    {{-- Deskripsi --}}
                                    <td class="py-4 px-4 text-xs text-zinc-500 dark:text-zinc-400">
                                        <p class="line-clamp-2 max-w-md">
                                            {{ $divisi->deskripsi ?: '—' }}
                                        </p>
                                    </td>

                                    {{-- Pengurus Count --}}
                                    <td class="py-4 px-4 text-center tabular-nums font-medium text-zinc-700 dark:text-zinc-300">
                                        {{ $divisi->pengurus_count }}
                                    </td>

                                    {{-- Status --}}
                                    <td class="py-4 px-4 text-center">
                                        <form method="POST" action="{{ route($prefix . '.divisi.toggle', $divisi) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button
                                                type="submit"
                                                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold cursor-pointer transition {{ $divisi->is_active ? 'bg-emerald-500/15 text-emerald-700 dark:text-emerald-400 hover:bg-emerald-500/25' : 'bg-zinc-200 dark:bg-zinc-700 text-zinc-600 dark:text-zinc-300 hover:bg-zinc-300 dark:hover:bg-zinc-600' }}"
                                                title="{{ __('Klik untuk mengubah status') }}"
                                            >
                                                <span class="size-1.5 rounded-full {{ $divisi->is_active ? 'bg-emerald-500' : 'bg-zinc-400' }}"></span>
                                                {{ $divisi->is_active ? __('Aktif') : __('Nonaktif') }}
                                            </button>
                                        </form>
                                    </td>

                                    {{-- Aksi (Dropdown) --}}
                                    <td class="py-4 px-4 text-right">
                                        <flux:dropdown position="bottom" align="end">
                                            <flux:button
                                                class="cursor-pointer"
                                                variant="subtle"
                                                size="sm"
                                                icon="ellipsis-vertical"
                                                aria-label="{{ __('Aksi') }}"
                                            />

                                            <flux:menu>
                                                <flux:menu.item
                                                    icon="pencil-square"
                                                    href="{{ route($prefix . '.divisi.edit', $divisi) }}"
                                                    wire:navigate
                                                >
                                                    {{ __('Edit') }}
                                                </flux:menu.item>

                                                <flux:modal.trigger name="delete-divisi-modal-{{ $divisi->id }}">
                                                    <flux:menu.item icon="trash" variant="danger">
                                                        {{ __('Hapus') }}
                                                    </flux:menu.item>
                                                </flux:modal.trigger>
                                            </flux:menu>
                                        </flux:dropdown>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($divisis->hasPages())
                    <div class="p-4 border-t border-zinc-200 dark:border-zinc-800">
                        {{ $divisis->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>

    {{-- Modal Konfirmasi Hapus Divisi --}}
    @foreach ($divisis as $divisi)
        <flux:modal name="delete-divisi-modal-{{ $divisi->id }}" focusable class="max-w-md w-full">
            <form
                method="POST"
                action="{{ route($prefix . '.divisi.destroy', $divisi) }}"
                x-data="{ submitting: false }"
                @submit="submitting = true"
                class="space-y-5"
            >
                @csrf
                @method('DELETE')

                <div>
                    <flux:heading size="lg">
                        {{ __('Hapus Divisi') }}
                    </flux:heading>
                    <flux:subheading class="mt-1">
                        {{ __('Apakah Anda yakin ingin menghapus divisi :nama? Data pengurus tetap tersimpan, tetapi tidak lagi terhubung ke divisi ini.', ['nama' => $divisi->nama]) }}
                    </flux:subheading>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <flux:modal.close>
                        <flux:button class="cursor-pointer" variant="filled" type="button" x-bind:disabled="submitting">{{ __('Batal') }}</flux:button>
                    </flux:modal.close>

                    <flux:button class="cursor-pointer" variant="danger" type="submit" x-bind:disabled="submitting">
                        <span class="inline-flex items-center justify-center gap-2">
                            <flux:icon.arrow-path x-show="submitting" x-cloak class="size-4 animate-spin" />
                            <span>{{ __('Hapus') }}</span>
                        </span>
                    </flux:button>
                </div>
            </form>
        </flux:modal>
    @endforeach
</x-layouts::app>
