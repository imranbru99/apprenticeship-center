@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Journeycove offers Apprentice Intake, Union Trade Tracks, OJT Skills Labs, Journeyman Review Desk, Employer Partner Registrar, and Continuing Trade Credentials pathways across Cleveland, Akron, Parma, Lakewood & Northeast Ohio.</p>
        <div class="grid-3">
            @foreach([
                ['apprentice-intake','Apprentice Intake','https://images.unsplash.com/photo-1581091226825-a6eabb98d507?auto=format&fit=crop&w=1600&q=80'],
                ['union-trade-tracks','Union Trade Tracks','https://images.unsplash.com/photo-1504917591158-50959af42fc4?auto=format&fit=crop&w=1600&q=80'],
                ['ojt-skills-labs','OJT Skills Labs','https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1600&q=80'],
                ['journeyman-review-desk','Journeyman Review Desk','https://images.unsplash.com/photo-1581092910564-313c66b8cd17?auto=format&fit=crop&w=1600&q=80'],
                ['employer-partner-registrar','Employer Partner Registrar','https://images.unsplash.com/photo-1535955493602-81f814ecf10e?auto=format&fit=crop&w=1600&q=80'],
                ['continuing-trade-credentials','Continuing Trade Credentials','https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&w=1600&q=80'],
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
