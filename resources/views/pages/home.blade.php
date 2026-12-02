@extends('layouts.app')

@section('title', 'Supplierdesk')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Kampala</p>
        <h1>Supplierdesk</h1>
        <p>Supplierdesk keeps a supplier, what they sell you, and the lead time in days.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Suppliers</a>
        </div>
        <ul><li><strong>Supplier</strong> — stored on each Supplier Manager record.</li><li><strong>Sells you</strong> — stored on each Supplier Manager record.</li><li><strong>Lead days</strong> — stored on each Supplier Manager record.</li><li><strong>Active</strong> — stored on each Supplier Manager record.</li></ul>
    </div>
</section>
@endsection
