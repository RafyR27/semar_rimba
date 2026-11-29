@php
    $prefix = auth()->user()?->role === 'staff' ? 'staff' : 'admin';
@endphp

<x-layouts::app :title="__('Kelola Data Pengurus')">
    <div class="flex flex-col gap-6 w-full">
        {{-- Page Header --}}
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
                <flux:heading size="xl" level="1">{{ __('Kelola Data Pengurus') }}</flux:heading>
                <flux:subheading size="lg" class="mt-1">
                    {{ __('Atur identitas, jabatan, dan divisi setiap pengurus.') }}
                </flux:subheading>
            </div>

            <flux:button class="cursor-pointer" variant="primary" icon="plus" href="{{ route($prefix . '.pengurus.create') }}" wire:navigate>
                {{ __('Tambah Pengurus') }}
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

        {{-- Search & Filter --}}
        <form
            method="GET"
            action="{{ route($prefix . '.pengurus.index') }}"
            x-data="{ submitting: false }"
            @submit="submitting = true"
            class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-3"
        >
            <div class="flex-1 min-w-60 max-w-md">
                <flux:input
                    name="search"
                    :value="$search"
                    icon="magnifying-glass"
                    :placeholder="__('Cari nama, NIM, atau jabatan...')"
                />
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <flux:button class="cursor-pointer" type="submit" variant="filled" x-bind:disabled="submitting">
                    <span class="inline-flex items-center justify-center gap-2">
                        <flux:icon.arrow-path x-show="submitting" x-cloak class="size-4 animate-spin" />
                        <span>{{ __('Cari') }}</span>
                    </span>
                </flux:button>

                <div class="w-48">
                    <flux:select name="divisi_id" @change="submitting = true; $el.form.submit()" aria-label="{{ __('Filter Divisi') }}">
                        <option value="">{{ __('Semua Divisi') }}</option>
                        @foreach ($divisis as $divisi)
                            <option value="{{ $divisi->id }}" @selected((string) $divisiId === (string) $divisi->id)>{{ $divisi->nama }}</option>
                        @endforeach
                    </flux:select>
                </div>

                @if ($search !== '' || $divisiId)
                    <flux:button
                        class="cursor-pointer"
                        variant="subtle"
                        href="{{ route($prefix . '.pengurus.index') }}"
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

        {{-- Pengurus Table --}}
        <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 overflow-hidden shadow-xs">
            @if ($penguruses->isEmpty())
                <div class="py-16 px-6 text-center">
                    <div class="w-12 h-12 rounded-full bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center mx-auto mb-3 text-zinc-400">
                        <flux:icon.users class="size-6" />
                    </div>
                    <flux:heading size="lg">{{ __('Belum Ada Data Pengurus') }}</flux:heading>
                    <flux:text class="mt-1 text-sm text-zinc-500 max-w-md mx-auto">
                        {{ __('Tambahkan data pengurus untuk mulai mengelola kepengurusan SEMAR RIMBA.') }}
                    </flux:text>
                    <div class="mt-6">
                        <flux:button class="cursor-pointer" variant="primary" icon="plus" href="{{ route($prefix . '.pengurus.create') }}" wire:navigate>
                            {{ __('Tambah Pengurus Sekarang') }}
                        </flux:button>
                    </div>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-zinc-50 dark:bg-zinc-800/60 border-b border-zinc-200 dark:border-zinc-700 text-xs text-zinc-500 uppercase tracking-wider font-semibold">
                            <tr>
                                <th scope="col" class="py-3 px-4 w-20">{{ __('Foto') }}</th>
                                <th scope="col" class="py-3 px-4 min-w-48">{{ __('Nama & NIM') }}</th>
                                <th scope="col" class="py-3 px-4 min-w-40">{{ __('Jabatan') }}</th>
                                <th scope="col" class="py-3 px-4 min-w-36">{{ __('Divisi') }}</th>
                                <th scope="col" class="py-3 px-4 w-28">{{ __('Angkatan') }}</th>
                                <th scope="col" class="py-3 px-4 w-32 text-center">{{ __('Status') }}</th>
                                <th scope="col" class="py-3 px-4 w-24 text-right">{{ __('Aksi') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                            @foreach ($penguruses as $pengurus)
                                <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/40 transition">
                                    {{-- Foto --}}
                                    <td class="py-4 px-4">
                                        <div class="size-12 rounded-full overflow-hidden bg-zinc-100 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 shadow-2xs flex items-center justify-center">
                                            @if ($pengurus->image_url)
                                                <img
                                                    src="{{ $pengurus->image_url }}"
                                                    alt="{{ $pengurus->nama }}"
                                                    class="w-full h-full object-cover object-center"
                                                    loading="lazy"
                                                />
                                            @else
                                                <flux:icon.user class="size-5 text-zinc-400" />
                                            @endif
                                        </div>
                                    </td>

                                    {{-- Nama & NIM --}}
                                    <td class="py-4 px-4">
                                        <div class="font-bold text-zinc-900 dark:text-white leading-snug">
                                            {{ $pengurus->nama }}
                                        </div>
                                        <div class="mt-0.5 text-xs text-zinc-500 dark:text-zinc-400">
                                            {{ $pengurus->nim ?: __('NIM belum diisi') }}
                                        </div>
                                    </td>

                                    {{-- Jabatan --}}
                                    <td class="py-4 px-4 text-zinc-700 dark:text-zinc-300">
                                        {{ $pengurus->jabatan }}
                                    </td>

                                    {{-- Divisi --}}
                                    <td class="py-4 px-4 text-zinc-700 dark:text-zinc-300">
                                        {{ $pengurus->divisi?->nama ?: '—' }}
                                    </td>

                                    {{-- Angkatan --}}
                                    <td class="py-4 px-4 text-zinc-700 dark:text-zinc-300 tabular-nums">
                                        {{ $pengurus->angkatan ?: '—' }}
                                    </td>

                                    {{-- Status --}}
                                    <td class="py-4 px-4 text-center">
                                        <form method="POST" action="{{ route($prefix . '.pengurus.toggle', $pengurus) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button
                                                type="submit"
                                                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold cursor-pointer transition {{ $pengurus->is_active ? 'bg-emerald-500/15 text-emerald-700 dark:text-emerald-400 hover:bg-emerald-500/25' : 'bg-zinc-200 dark:bg-zinc-700 text-zinc-600 dark:text-zinc-300 hover:bg-zinc-300 dark:hover:bg-zinc-600' }}"
                                                title="{{ __('Klik untuk mengubah status') }}"
                                            >
                                                <span class="size-1.5 rounded-full {{ $pengurus->is_active ? 'bg-emerald-500' : 'bg-zinc-400' }}"></span>
                                                {{ $pengurus->is_active ? __('Aktif') : __('Nonaktif') }}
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
                                                    href="{{ route($prefix . '.pengurus.edit', $pengurus) }}"
                                                    wire:navigate
                                                >
                                                    {{ __('Edit') }}
                                                </flux:menu.item>

                                                <flux:modal.trigger name="delete-pengurus-modal-{{ $pengurus->id }}">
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

                @if ($penguruses->hasPages())
                    <div class="p-4 border-t border-zinc-200 dark:border-zinc-800">
                        {{ $penguruses->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>

    {{-- Modal Konfirmasi Hapus Pengurus --}}
    @foreach ($penguruses as $pengurus)
        <flux:modal name="delete-pengurus-modal-{{ $pengurus->id }}" focusable class="max-w-md w-full">
            <form
                method="POST"
                action="{{ route($prefix . '.pengurus.destroy', $pengurus) }}"
                x-data="{ submitting: false }"
                @submit="submitting = true"
                class="space-y-5"
            >
                @csrf
                @method('DELETE')

                <div>
                    <flux:heading size="lg">
                        {{ __('Hapus Pengurus') }}
                    </flux:heading>
                    <flux:subheading class="mt-1">
                        {{ __('Apakah Anda yakin ingin menghapus data pengurus :nama? Foto di Cloudinary juga akan dihapus secara permanen.', ['nama' => $pengurus->nama]) }}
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
