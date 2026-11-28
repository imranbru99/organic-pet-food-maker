@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Verdant Bowl produces organic dog food, organic cat food, limited-ingredient lines, wholesale retail packs, farm co-pack runs, and subscription refill programs across Oregon.</p>
        <div class="grid-3">
            @foreach([
                ['organic-dog-food','Organic Dog Food','https://images.unsplash.com/photo-1464226184884-fa280b87c399?auto=format&fit=crop&w=1600&q=80'],
                ['organic-cat-food','Organic Cat Food','https://images.unsplash.com/photo-1416879595882-3373a0480b5b?auto=format&fit=crop&w=1600&q=80'],
                ['limited-ingredient','Limited-Ingredient Line','https://images.unsplash.com/photo-1589924691995-400dc9dac9cb?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-pack','Wholesale Retail Pack','https://images.unsplash.com/photo-1450778869180-41d0601e046e?auto=format&fit=crop&w=1600&q=80'],
                ['farm-copack','Farm Co-Pack Run','https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=1600&q=80'],
                ['subscription-refill','Subscription Refill','https://images.unsplash.com/photo-1601758228041-f3b2795255f1?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
