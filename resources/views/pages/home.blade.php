@extends('layouts.app')

@section('title', 'Clientnote')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Kampala</p>
        <h1>Clientnote</h1>
        <p>Clientnote is a note on a customer that the next person should read before they call.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Notes</a>
        </div>
        <ul><li><strong>Customer</strong> — stored on each Customer Notes record.</li><li><strong>Note</strong> — stored on each Customer Notes record.</li><li><strong>Wrote</strong> — stored on each Customer Notes record.</li><li><strong>Read before calling</strong> — stored on each Customer Notes record.</li></ul>
    </div>
</section>
@endsection
