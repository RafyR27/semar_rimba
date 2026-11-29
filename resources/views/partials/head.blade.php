<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

@php
    $isPanel = auth()->check() && request()->routeIs('admin.*', 'staff.*', 'penulis.*', 'dashboard', 'profile.*', 'user-password.*', 'appearance.*', 'two-factor.*');
    $titleSuffix = $isPanel ? ucfirst(auth()->user()->role) : config('app.name', 'Semar Rimba');
@endphp

<title>
    {{ filled($title ?? null) ? $title . ' | ' . $titleSuffix : $titleSuffix }}
</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Yellowtail&display=swap" rel="stylesheet">

<link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
<link rel="shortcut icon" type="image/png" href="{{ asset('images/logo.png') }}">
<link rel="apple-touch-icon" href="{{ asset('images/logo.png') }}">

@fonts

@vite(['resources/css/app.css', 'resources/js/app.js'])
@fluxAppearance
