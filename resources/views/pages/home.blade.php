@extends('layouts.app')

@section('title', 'Scorchlane Kitchen')
@section('meta_description', 'Heat ladders, private-label bottles, and wholesale cases for Central Texas — cook sheets and lot codes tracked like production, not folklore.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Scorchlane<br>Kitchen</h1>
        <p>Heat ladders, private-label bottles, and wholesale cases for Central Texas — cook sheets and lot codes tracked like production, not folklore.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a heat sample</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View sauce programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Scorchlane provides custom sauce development, wholesale bottled hot sauce, private-label runs, restaurant house sauces, tasting flights, and pop-up heat bars across Central Texas.</p>
        <div class="grid-3">
            @foreach([
                ['custom-sauce','Custom Sauces','Heat ladders with cook sheets.','https://images.unsplash.com/photo-1565929753437-b5ef4a5d8d4e?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-cases','Wholesale Cases','Lot-coded bottles for kitchens.','https://images.unsplash.com/photo-1472476443507-c7a5948772fc?auto=format&fit=crop&w=1600&q=80'],
                ['private-label','Private Label','Artwork and heat claims.','https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Texas kitchens choose Scorchlane</h2>
        <p class="lede">Sauce makers who publish Scoville targets and cook windows — so buyers know what heat lands in the bottle.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Heat ladders</h3>
                <p>Mild-to-wild targets sit on every recipe lock.</p>
            </div>
            <div class="panel">
                <h3>Lot-coded cooks</h3>
                <p>Pepper lots and cook times are logged before filling.</p>
            </div>
            <div class="panel">
                <h3>ERP-run inventory</h3>
                <p>Peppers, vinegar, bottles, and cases stay visible for cook day.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Scorchlane ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>16</strong> Active SKUs</div>
                    <div class="metric"><strong>$145k</strong> Pipeline</div>
                    <div class="metric"><strong>320</strong> Cases ready</div>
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
