@extends('layouts.app')

@section('title', 'Catalog')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Edinburgh</p>
        <h1>Catalog</h1>
        <p>Catalog lists a product, a price, a unit, and whether it is for sale.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Catalog</a>
        </div>
        <ul><li><strong>Product</strong> — stored on each Product Catalog record.</li><li><strong>Price</strong> — stored on each Product Catalog record.</li><li><strong>Unit</strong> — stored on each Product Catalog record.</li><li><strong>For sale</strong> — stored on each Product Catalog record.</li></ul>
    </div>
</section>
@endsection
