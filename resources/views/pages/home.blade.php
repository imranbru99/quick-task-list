@extends('layouts.app')

@section('title', 'Snaplist')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Osaka</p>
        <h1>Snaplist</h1>
        <p>Snaplist is for tasks captured in under ten seconds, then either done or dropped.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Snap</a>
        </div>
        <ul><li><strong>Phrase</strong> — stored on each Quick Task List record.</li><li><strong>Minutes</strong> — stored on each Quick Task List record.</li><li><strong>Keep</strong> — stored on each Quick Task List record.</li><li><strong>Drop reason</strong> — stored on each Quick Task List record.</li></ul>
    </div>
</section>
@endsection
