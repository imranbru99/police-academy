@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Shieldlane offers Police Academy Admissions, Law Enforcement Degree Tracks, Tactical Training Labs, Certification & POST Desk, Campus Housing & Registrar, and Continuing Law Enforcement Education pathways across Quantico, Woodbridge, Dale City, Fredericksburg & Northern Virginia.</p>
        <div class="grid-3">
            @foreach([
                ['police-academy-admissions','Police Academy Admissions','https://images.unsplash.com/photo-1589820211174-2033c51d82cb?auto=format&fit=crop&w=1600&q=80'],
                ['law-enforcement-degree-tracks','Law Enforcement Degree Tracks','https://images.unsplash.com/photo-1556760544-740468a21836?auto=format&fit=crop&w=1600&q=80'],
                ['tactical-training-labs','Tactical Training Labs','https://images.unsplash.com/photo-1566492031773-bd4f21f6c704?auto=format&fit=crop&w=1600&q=80'],
                ['certification-post-desk','Certification & POST Desk','https://images.unsplash.com/photo-1609198665423-0b7c2a5f6761?auto=format&fit=crop&w=1600&q=80'],
                ['campus-housing-registrar','Campus Housing & Registrar','https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&w=1600&q=80'],
                ['continuing-law-enforcement-education','Continuing Law Enforcement Education','https://images.unsplash.com/photo-1515876309260-6275029a6089?auto=format&fit=crop&w=1600&q=80'],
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
