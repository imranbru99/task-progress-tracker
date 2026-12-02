@extends('layouts.app')

@section('title', 'Percentask')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Lisbon</p>
        <h1>Percentask</h1>
        <p>Percentask tracks a task as a percent, a last update, and what moved the number.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Progress</a>
        </div>
        <ul><li><strong>Task</strong> — stored on each Task Progress Tracker record.</li><li><strong>Percent</strong> — stored on each Task Progress Tracker record.</li><li><strong>Updated</strong> — stored on each Task Progress Tracker record.</li><li><strong>What moved it</strong> — stored on each Task Progress Tracker record.</li></ul>
    </div>
</section>
@endsection
