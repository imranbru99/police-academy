@extends('layouts.app')

@section('title', 'Shieldlane Police Academy')
@section('meta_description', 'Shieldlane connects police academy admissions, law enforcement degree tracks, tactical training labs, certification & post desk, campus housing & registrar, and continuing law enforcement education on one ERP — so transcripts, placements, and adviser notes stop living in separate silos.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Shieldlane<br>Police Academy</h1>
        <p>Shieldlane connects police academy admissions, law enforcement degree tracks, tactical training labs, certification & post desk, campus housing & registrar, and continuing law enforcement education on one ERP — so transcripts, placements, and adviser notes stop living in separate silos.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Schedule a police academy admissions consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore police academy programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Shieldlane offers Police Academy Admissions, Law Enforcement Degree Tracks, Tactical Training Labs, Certification & POST Desk, Campus Housing & Registrar, and Continuing Law Enforcement Education pathways across Quantico, Woodbridge, Dale City, Fredericksburg & Northern Virginia.</p>
        <div class="grid-3">
            @foreach([
                ['police-academy-admissions','Police Academy Admissions','Checklists committees can audit.','https://images.unsplash.com/photo-1589820211174-2033c51d82cb?auto=format&fit=crop&w=1600&q=80'],
                ['law-enforcement-degree-tracks','Law Enforcement Degree Tracks','Degree maps advisers share.','https://images.unsplash.com/photo-1556760544-740468a21836?auto=format&fit=crop&w=1600&q=80'],
                ['tactical-training-labs','Tactical Training Labs','Tactical Training Labs linked to one timeline.','https://images.unsplash.com/photo-1566492031773-bd4f21f6c704?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Fredericksburg students choose Shieldlane</h2>
        <p class="lede">A police academy that treats admissions, degree programs, specialty services, housing, and lifelong learning as one student record — not six disconnected offices.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Admissions with visible milestones</h3>
                <p>Application checklists and document queues post to the student portal before committee review.</p>
            </div>
            <div class="panel">
                <h3>Programs tied to degree audits</h3>
                <p>Faculty advisers share the same program map registrars use for clearance.</p>
            </div>
            <div class="panel">
                <h3>ERP-ready student services</h3>
                <p>Wellness, housing, and specialty desk notes reference one identity timeline.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Shieldlane ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>3,420</strong> Enrolled students</div>
                    <div class="metric"><strong>$8.6M</strong> Tuition pipeline</div>
                    <div class="metric"><strong>186</strong> Admissions in review</div>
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
