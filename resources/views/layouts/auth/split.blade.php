<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white antialiased dark:bg-linear-to-b dark:from-neutral-950 dark:to-neutral-900">
        <div class="relative grid h-dvh flex-col items-center justify-center px-8 sm:px-0 lg:max-w-none lg:grid-cols-2 lg:px-0">
            <div class="bg-muted relative hidden h-full flex-col p-10 text-white lg:flex dark:border-e dark:border-neutral-800">
                <div class="absolute inset-0 bg-neutral-900"></div>
                <a href="{{ route('home') }}" class="relative z-20 flex items-center gap-2.5 text-lg font-medium" wire:navigate>
                    <img src="{{ asset('images/logo.png') }}" alt="SEMAR RIMBA" class="size-8 object-contain" />
                    <span>SEMAR RIMBA</span>
                </a>

                <div class="relative z-20 mt-auto">
                    <blockquote class="space-y-2">
                        <flux:heading size="lg">&ldquo;Menjaga kelestarian alam, menumbuhkan solidaritas rimbawan, dan mencatat setiap jejak pengabdian.&rdquo;</flux:heading>
                        <footer><flux:heading>SEMAR RIMBA &middot; Politeknik STIA LAN Bandung</flux:heading></footer>
                    </blockquote>
                </div>
            </div>
            <div class="w-full lg:p-8">
                <div class="mx-auto flex w-full flex-col justify-center space-y-6 sm:w-[350px]">
                    <a href="{{ route('home') }}" class="z-20 flex flex-col items-center gap-2 font-medium lg:hidden" wire:navigate>
                        <img src="{{ asset('images/logo.png') }}" alt="SEMAR RIMBA" class="size-10 object-contain" />
                        <span class="text-sm font-semibold text-zinc-900 dark:text-white">SEMAR RIMBA</span>
                    </a>
                    {{ $slot }}
                </div>
            </div>
        </div>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
