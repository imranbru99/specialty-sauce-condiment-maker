@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Jarflame makes hot sauces, BBQ glazes, chili crisps, pickled condiments, private-label runs, and wholesale case packs for Louisville kitchens and Kentucky retailers.</p>
        <div class="grid-3">
            @foreach([
                ['hot-sauces','Hot Sauces','https://images.unsplash.com/photo-1596040033229-a0b34aec04e4?auto=format&fit=crop&w=1600&q=80'],
                ['bbq-glazes','BBQ Glazes','https://images.unsplash.com/photo-1472476443507-c7a9bc58ca70?auto=format&fit=crop&w=1600&q=80'],
                ['chili-crisps','Chili Crisps','https://images.unsplash.com/photo-1620706857370-e1b9770e0759?auto=format&fit=crop&w=1600&q=80'],
                ['pickled-condiments','Pickled Condiments','https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?auto=format&fit=crop&w=1600&q=80'],
                ['private-label','Private Label','https://images.unsplash.com/photo-1547592166-23ac45744acd?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-cases','Wholesale Cases','https://images.unsplash.com/photo-1516594798947-e65505dbb29d?auto=format&fit=crop&w=1600&q=80'],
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
