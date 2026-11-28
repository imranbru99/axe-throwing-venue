@extends('layouts.app')

@section('title', 'Timberthrow Social')
@section('meta_description', 'Timberthrow Social is a Nashville axe throwing venue with lane bookings, leagues, coaching, and private events for groups and corporate nights.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Timberthrow<br>Social</h1>
        <p>Lane bookings, coach-led warmups, and league nights - Nashville axe throwing with safety briefings that stay sharp and scores that stay fair.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a lane</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See venue services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Timberthrow offers open lanes, private parties, league nights, coaching clinics, mobile targets, and corporate challenges across Middle Tennessee.</p>
        <div class="grid-3">
            @foreach([
                ['open-lane-session','Open Lane Session','Coach briefing then timed throws.','https://images.unsplash.com/photo-1599058945522-28d584b6f14f?auto=format&fit=crop&w=1600&q=80'],
                ['private-party','Private Party','Birthdays and bachelor nights hosted.','https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&w=1600&q=80'],
                ['league-night','League Night','Standings, rivalries, and weekly scores.','https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Nashville throws at Timberthrow</h2>
        <p class="lede">Coaches who teach form first, lanes that turn over on time, and events that feel hosted - not improvised.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Safety briefings every start</h3>
                <p>No throw without a signed waiver and coach cue.</p>
            </div>
            <div class="panel">
                <h3>League nights with standings</h3>
                <p>Scores sync so rivalries stay documented.</p>
            </div>
            <div class="panel">
                <h3>ERP-run venue desk</h3>
                <p>Lanes, inventory, invoices, and appointments live in Filament.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Timberthrow ERP used to manage cases, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>14</strong> Open lanes</div>
                    <div class="metric"><strong>$19k</strong> Events</div>
                    <div class="metric"><strong>8</strong> League teams</div>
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
        <p class="lede">Practical notes for customers and staff.</p>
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