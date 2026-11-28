@extends('layouts.app')

@section('title', 'Jarflame Condiments')
@section('meta_description', 'Louisville hot sauces, glazes, and pickles with recipe locks on every batch — so retail shelves and restaurant kegs taste like the same jar that passed QC this morning.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Jarflame<br>Condiments</h1>
        <p>Louisville hot sauces, glazes, and pickles with recipe locks on every batch — so retail shelves and restaurant kegs taste like the same jar that passed QC this morning.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Order wholesale or retail</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse sauces & condiments</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Jarflame makes hot sauces, BBQ glazes, chili crisps, pickled condiments, private-label runs, and wholesale case packs for Louisville kitchens and Kentucky retailers.</p>
        <div class="grid-3">
            @foreach([
                ['hot-sauces','Hot Sauces','Recipe-locked heat with clear jar lots.','https://images.unsplash.com/photo-1596040033229-a0b34aec04e4?auto=format&fit=crop&w=1600&q=80'],
                ['private-label','Private Label','Custom formulas and labels for kitchens.','https://images.unsplash.com/photo-1472476443507-c7a9bc58ca70?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-cases','Wholesale Cases','Kentucky cases that match the invoice.','https://images.unsplash.com/photo-1620706857370-e1b9770e0759?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Kentucky bottles with Jarflame</h2>
        <p class="lede">Makers who treat acid balance, heat curves, and lot codes as craft — tracked in one production ERP.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Recipe locks</h3>
                <p>Batch formulas stay on the ticket so heat and acid repeat.</p>
            </div>
            <div class="panel">
                <h3>Wholesale that arrives labeled</h3>
                <p>Case packs and invoices match before the truck leaves.</p>
            </div>
            <div class="panel">
                <h3>ERP-run kitchen</h3>
                <p>Inventory, invoices, and tasting appointments live in Filament.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Jarflame ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>22</strong> Open batches</div>
                    <div class="metric"><strong>$76k</strong> Month sales</div>
                    <div class="metric"><strong>64</strong> SKU jars</div>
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
