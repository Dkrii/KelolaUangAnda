@props(['amount', 'currency' => null])

@php
$currency = $currency ?: (auth()->user()?->currency ?? 'IDR');
$formatted = \App\Support\Money::format($amount, $currency);
@endphp

<span {{ $attributes }}>{{ $formatted }}</span>
