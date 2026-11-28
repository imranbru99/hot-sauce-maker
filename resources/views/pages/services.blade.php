@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Scorchlane provides custom sauce development, wholesale bottled hot sauce, private-label runs, restaurant house sauces, tasting flights, and pop-up heat bars across Central Texas.</p>
        <div class="grid-3">
            @foreach([
                ['custom-sauce','Custom Sauce Development','https://images.unsplash.com/photo-1565929753437-b5ef4a5d8d4e?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-cases','Wholesale Bottled Cases','https://images.unsplash.com/photo-1472476443507-c7a5948772fc?auto=format&fit=crop&w=1600&q=80'],
                ['private-label','Private-Label Runs','https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?auto=format&fit=crop&w=1600&q=80'],
                ['house-sauce','Restaurant House Sauce','https://images.unsplash.com/photo-1592419044706-39796d40f98c?auto=format&fit=crop&w=1600&q=80'],
                ['tasting-flight','Tasting Flights','https://images.unsplash.com/photo-1547592166-23ac45744acd?auto=format&fit=crop&w=1600&q=80'],
                ['popup-heat-bar','Pop-up Heat Bar','https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?auto=format&fit=crop&w=1600&q=80'],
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
