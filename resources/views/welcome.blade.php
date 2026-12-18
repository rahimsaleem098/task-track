@extends('layouts.app')

@section('title', 'Welcome')

@section('content')
<section class="welcome-hero">
    @auth
        <span class="eyebrow"><span class="eyebrow-dot"></span> Your workspace is ready</span>
        <h1>Welcome back,<br><span>{{ auth()->user()->name }}</span></h1>
        <p>Pick up where you left off and keep your projects moving forward.</p>
        <a href="{{ route('projects.index') }}" class="btn btn-primary btn-lg">Go to my projects <span aria-hidden="true">&rarr;</span></a>
    @else
        <div class="hero-copy">
            <span class="eyebrow"><span class="eyebrow-dot"></span> A calmer way to get things done</span>
            <h1>Big plans.<br><span>Clear next steps.</span></h1>
            <p>Keep projects organized, track the little wins, and make steady progress without the clutter.</p>
            <div class="d-flex flex-wrap gap-3">
                <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Start organizing <span aria-hidden="true">&rarr;</span></a>
                <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-lg">I already have an account</a>
            </div>
        </div>
        <div class="hero-preview" aria-label="Illustration of a project card">
            <div class="preview-topline"><span class="preview-icon">✓</span><span>PROJECT OVERVIEW</span><span class="preview-menu">•••</span></div>
            <h2>Launch the new idea</h2>
            <p>Small steps add up to meaningful progress.</p>
            <div class="preview-progress-label"><span>Progress</span><strong>68%</strong></div>
            <div class="progress preview-progress" role="progressbar" aria-label="Project progress" aria-valuenow="68" aria-valuemin="0" aria-valuemax="100"><div class="progress-bar" style="width: 68%"></div></div>
            <div class="preview-footer"><span><i></i> 4 tasks in progress</span><span>Due Friday</span></div>
            <div class="floating-check" aria-hidden="true">✓</div>
        </div>
    @endauth
</section>

@guest
<section class="feature-row" aria-label="TaskTrack features">
    <div><span class="feature-number">01</span><h2>Keep it together</h2><p>Group related work into focused projects.</p></div>
    <div><span class="feature-number">02</span><h2>See your progress</h2><p>Know what's done and what needs attention.</p></div>
    <div><span class="feature-number">03</span><h2>Make room to focus</h2><p>Spend less time organizing and more time doing.</p></div>
</section>
@endguest
@endsection
