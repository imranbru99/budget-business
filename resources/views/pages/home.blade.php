@extends('layouts.app')

@section('title', 'Bizbudget')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Osaka</p>
        <h1>Bizbudget</h1>
        <p>Bizbudget sets a department cap for a month and the actual spend.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Budget</a>
        </div>
        <ul><li><strong>Department</strong> — stored on each Budget Business record.</li><li><strong>Month</strong> — stored on each Budget Business record.</li><li><strong>Cap</strong> — stored on each Budget Business record.</li><li><strong>Actual</strong> — stored on each Budget Business record.</li></ul>
    </div>
</section>
@endsection
