@extends('layouts.app')

@section('title', 'Verdant Bowl Co')
@section('meta_description', 'Organic small-batch pet food from Eugene — farm-sourced ingredients, lot tracking, and wholesale programs that keep retailers stocked without mystery blends.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Verdant<br>Bowl Co</h1>
        <p>Organic small-batch pet food from Eugene — farm-sourced ingredients, lot tracking, and wholesale programs that keep retailers stocked without mystery blends.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a wholesale kit</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore food programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Verdant Bowl produces organic dog food, organic cat food, limited-ingredient lines, wholesale retail packs, farm co-pack runs, and subscription refill programs across Oregon.</p>
        <div class="grid-3">
            @foreach([
                ['organic-dog-food','Organic Dog Food','Lot-tracked small-batch formulas.','https://images.unsplash.com/photo-1464226184884-fa280b87c399?auto=format&fit=crop&w=1600&q=80'],
                ['limited-ingredient','Limited Ingredient','Short lists for sensitive pets.','https://images.unsplash.com/photo-1416879595882-3373a0480b5b?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-pack','Wholesale Packs','Retail cases with shelf tags.','https://images.unsplash.com/photo-1589924691995-400dc9dac9cb?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why partners choose Verdant Bowl</h2>
        <p class="lede">A Willamette maker that treats organic sourcing, lot codes, and cold-chain notes as product — not fine print.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Transparent lots</h3>
                <p>Every batch carries farm and lot notes so retailers can answer customer questions.</p>
            </div>
            <div class="panel">
                <h3>Organic-first recipes</h3>
                <p>Certified organic ingredients with clear protein and produce sourcing.</p>
            </div>
            <div class="panel">
                <h3>ERP-run production</h3>
                <p>Mix schedules, inventory, and wholesale invoices live in one ops stack.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Verdant Bowl ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>14</strong> Active lots</div>
                    <div class="metric"><strong>$128k</strong> Pipeline</div>
                    <div class="metric"><strong>36</strong> Pallet slots</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
