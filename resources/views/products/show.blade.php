@extends('layouts.app')

@section('content')
@include('layouts.partials.navbar')

<section class="feature" style="padding-top: 120px; padding-bottom: 120px;">
    <div class="container">
        <div class="section-header" style="margin-bottom: 30px;">
            <h2>single product</h2>
            <p style="margin-top: 10px; margin-bottom: 0;">Detailed product information and admin management actions.</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success" style="margin-bottom: 20px;">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger" style="margin-bottom: 20px;">{{ session('error') }}</div>
        @endif

        <div class="row">
            <div class="col-sm-5">
                <div class="single-feature" style="padding: 20px; border: 1px solid #f0f2f7; background: #fff;">
                    <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('assets/images/collection/arrivals1.png') }}" alt="product image" style="width: 100%; height: 320px; object-fit: cover;">
                </div>
            </div>
            <div class="col-sm-7">
                <div class="single-feature" style="padding: 30px; border: 1px solid #f0f2f7; min-height: 100%; background: #fff;">
                    <span style="display: inline-block; margin-bottom: 12px; padding: 3px 10px; font-size: 11px; text-transform: uppercase; border: 1px solid #eceff2;">{{ ucfirst($product->category?->value ?? (string) $product->category) }}</span>
                    <h3 style="margin-top: 0;">{{ $product->name }}</h3>
                    <h4 style="margin-bottom: 20px;">${{ number_format((float) $product->price, 2) }}</h4>
                    <p style="margin-bottom: 30px;">{{ $product->description }}</p>
                    <a href="{{ route('products.index') }}" class="btn-cart welcome-add-cart" style="display: inline-block; border: 0; margin-right: 10px; border-radius: 4px;">Back to Products</a>
                    @if(auth()->check() && auth()->user()->is_admin)
                        <a href="{{ route('products.edit', $product) }}" class="btn-cart welcome-add-cart" style="display: inline-block; border: 0; margin-right: 10px; border-radius: 4px;">Edit Product</a>
                        <form method="POST" action="{{ route('products.destroy', $product) }}" style="display: inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-cart welcome-add-cart" style="border: 0; border-radius: 4px;" onclick="return confirm('Delete this product?')">Delete Product</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
