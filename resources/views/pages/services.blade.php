@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Dentinstcrest offers Dental Readiness Diagnostic, Oral Sciences Math Coaching, Dental Terminology Block, Ross Ave Skills Lab, Dental Assisting Cohort, and Clinic Lead Progress Review across Dallas, Fort Worth, Plano, Irving & DFW Metro.</p>
        <div class="grid-3">
            @foreach([
                ['dental-readiness-diagnostic','Dental Readiness Diagnostic','https://images.unsplash.com/photo-1606811842810-8d1c18d72d0e?auto=format&fit=crop&w=1600&q=80'],
                ['oral-sciences-math-coaching','Oral Sciences Math Coaching','https://images.unsplash.com/photo-1588776814546-95fe3610f430?auto=format&fit=crop&w=1600&q=80'],
                ['dental-terminology-block','Dental Terminology Block','https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=1600&q=80'],
                ['ross-ave-skills-lab','Ross Ave Skills Lab','https://images.unsplash.com/photo-1559837275-eb6bb98c9995?auto=format&fit=crop&w=1600&q=80'],
                ['dental-assisting-cohort','Dental Assisting Cohort','https://images.unsplash.com/photo-1576091160474-e2d9d7003bfb?auto=format&fit=crop&w=1600&q=80'],
                ['clinic-lead-progress-review','Clinic Lead Progress Review','https://images.unsplash.com/photo-1609840114033-644790f42629?auto=format&fit=crop&w=1600&q=80'],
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
