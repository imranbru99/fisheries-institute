@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Fishinstspan offers Marine Skills Diagnostic, Stock Assessment Coaching, Marine Biology Literacy Block, B Street Dock Lab, Coastal Fisheries Cohort, and Harbor Master Progress Review across San Diego, La Jolla, Chula Vista, Oceanside & San Diego County.</p>
        <div class="grid-3">
            @foreach([
                ['marine-skills-diagnostic','Marine Skills Diagnostic','https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1600&q=80'],
                ['stock-assessment-coaching','Stock Assessment Coaching','https://images.unsplash.com/photo-1559827278-e6a41d25d24d?auto=format&fit=crop&w=1600&q=80'],
                ['marine-biology-literacy-block','Marine Biology Literacy Block','https://images.unsplash.com/photo-1559827260-dc66d52bef19?auto=format&fit=crop&w=1600&q=80'],
                ['b-street-dock-lab','B Street Dock Lab','https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80'],
                ['coastal-fisheries-cohort','Coastal Fisheries Cohort','https://images.unsplash.com/photo-1503676260728-1c00da237a0e?auto=format&fit=crop&w=1600&q=80'],
                ['harbor-master-progress-review','Harbor Master Progress Review','https://images.unsplash.com/photo-1560523160-4ca8c7921c24?auto=format&fit=crop&w=1600&q=80'],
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
