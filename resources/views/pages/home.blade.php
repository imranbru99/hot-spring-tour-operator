@extends('layouts.app')

@section('title', 'Thermkeel Hot Spring Routes')
@section('meta_description', 'Calistoga soak trips with mineral boards, pool windows, and soak holds on one chart - not an itinerary that loses the next reservation hour.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Thermkeel<br>Hot Spring Routes</h1>
        <p>Calistoga soak trips with mineral boards, pool windows, and soak holds on one chart - not an itinerary that loses the next reservation hour.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan a hot spring tour</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse hot spring services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Thermkeel provides soak briefs, pool-match desks, mineral stacks, kit routing, transfer logistics, and trip-week support across Calistoga hot spring corridors.</p>
        <div class="grid-3">
            @foreach([
                ['soak-brief','Soak Brief','Springs and dates first.','https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1600&q=80'],
                ['pool-match-desk','Pool Match Desk','Temperature notes before tickets.','https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1600&q=80'],
                ['mineral-stack','Mineral Stack','Days through last mineral evening.','https://images.unsplash.com/photo-1528360983277-13d3bfd7ab8a?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Calistoga travelers choose Thermkeel</h2>
        <p class="lede">A hot spring tour operator that treats soak briefs, pool desks, and mineral logistics as one continuum travelers can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Soak boards that stick</h3>
                <p>Pool notes and mineral windows live with the tour.</p>
            </div>
            <div class="panel">
                <h3>Mineral windows that do not drift</h3>
                <p>Reservation holds sit beside transfer maps.</p>
            </div>
            <div class="panel">
                <h3>ERP-run soak ops</h3>
                <p>Tours, kit packs, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Thermkeel ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>26</strong> Hot spring tours in pipeline</div>
                    <div class="metric"><strong>$580k</strong> Booking pipeline</div>
                    <div class="metric"><strong>12</strong> Open brief slots</div>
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
