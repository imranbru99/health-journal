@extends('layouts.app')

@section('title', 'Bodyline')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Kampala</p>
        <h1>Bodyline</h1>
        <p>Bodyline is a private note about how the body felt, a symptom, and a date.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Health</a>
        </div>
        <ul><li><strong>Date</strong> — stored on each Health Journal record.</li><li><strong>Symptom</strong> — stored on each Health Journal record.</li><li><strong>How it felt</strong> — stored on each Health Journal record.</li><li><strong>Private</strong> — stored on each Health Journal record.</li></ul>
    </div>
</section>
@endsection
