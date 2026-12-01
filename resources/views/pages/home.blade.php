@extends('layouts.app')

@section('title', 'Prairiehold State University')
@section('meta_description', 'Prairiehold links state admissions, undergraduate colleges, extension research, student services, residence halls, and workforce continuing ed on one land-grant ERP — so rural commuters and on-campus residents share the same registrar truth.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Prairiehold<br>State University</h1>
        <p>Prairiehold links state admissions, undergraduate colleges, extension research, student services, residence halls, and workforce continuing ed on one land-grant ERP — so rural commuters and on-campus residents share the same registrar truth.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Begin a state admissions file</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore state degree colleges</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Prairiehold offers undergraduate admissions, degree programs, graduate research intake, student services desks, housing and registrar workflows, and continuing education pathways across Ames, Des Moines, Boone, Nevada & Central Iowa.</p>
        <div class="grid-3">
            @foreach([
                ['undergraduate-admissions','Undergraduate Admissions','Checklists committees can audit.','https://images.unsplash.com/photo-1523050854058-704cddac0c0e?auto=format&fit=crop&w=1600&q=80'],
                ['undergraduate-programs','Undergraduate Programs','Majors with shared degree maps.','https://images.unsplash.com/photo-1541337867411-e94e4f55b4b6?auto=format&fit=crop&w=1600&q=80'],
                ['student-services','Student Services','Aid, wellness, and career desks.','https://images.unsplash.com/photo-1517245386807-bb43d6902f11?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Central Iowa chooses Prairiehold</h2>
        <p class="lede">A state campus that connects extension offices, academic colleges, student services, and housing on one statewide student identity — built for land-grant scale.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Statewide admissions with residency logic</h3>
                <p>In-state and regional fee tables publish before students commit to deposit.</p>
            </div>
            <div class="panel">
                <h3>Land-grant programs with extension ties</h3>
                <p>Undergraduate majors link to extension research jobs extension staff can invoice.</p>
            </div>
            <div class="panel">
                <h3>Residence halls on the same ERP as commuter services</h3>
                <p>Housing assignments and parking permits attach to one Ames student record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Prairiehold ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>31,050</strong> Enrolled students</div>
                    <div class="metric"><strong>$52.8M</strong> Tuition pipeline</div>
                    <div class="metric"><strong>2,040</strong> Extension enrollments</div>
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
