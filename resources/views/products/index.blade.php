@extends('layouts.app')

@section('content')
@include('layouts.partials.navbar')

<section class="new-arrivals" style="padding-top: 120px; padding-bottom: 120px;">
    <div class="container">
        <div class="section-header" style="margin-bottom: 30px;">
            <h2>products</h2>
            <p style="margin-top: 10px; margin-bottom: 0;">Explore our curated catalog of modern furniture.</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success" style="margin-bottom: 20px;">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger" style="margin-bottom: 20px;">{{ session('error') }}</div>
        @endif

        @if(auth()->check() && auth()->user()->is_admin)
            <div style="margin-bottom: 30px; text-align: right;">
                <a href="{{ route('products.create') }}" class="btn-cart welcome-add-cart" style="display: inline-block; border: 0; border-radius: 4px;">Create Product</a>
            </div>
        @endif

        <div class="new-arrivals-content">
            <div class="row">
                @forelse ($products as $product)
                    <div class="col-md-3 col-sm-6" style="margin-bottom: 30px;">
                        <div class="single-new-arrival" style="border: 1px solid #f0f2f7; padding: 14px; min-height: 360px;">
                            <a href="{{ route('products.show', $product) }}" class="single-new-arrival-bg" style="display: block; padding: 16px; border: 1px solid #f7f8fa;">
                                <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('assets/images/collection/arrivals1.png') }}" alt="product image" style="height: 180px; width: 100%; object-fit: cover;">
                            </a>
                            <div style="margin-top: 12px;">
                                <span style="display: inline-block; padding: 3px 10px; font-size: 11px; text-transform: uppercase; border: 1px solid #eceff2; margin-bottom: 10px;">{{ ucfirst($product->category?->value ?? (string) $product->category) }}</span>
                            </div>
                            <h4><a href="{{ route('products.show', $product) }}">{{ $product->name }}</a></h4>
                            <p class="arrival-product-price">${{ number_format((float) $product->price, 2) }}</p>
                            <a href="{{ route('products.show', $product) }}" class="btn-cart welcome-add-cart" style="display: inline-block; border: 0; margin-top: 8px; border-radius: 4px;">View Details</a>
                        </div>
                    </div>
                @empty
                    <div class="col-sm-12">
                        <div class="single-feature" style="padding: 20px; border: 1px solid #f0f2f7; text-align: center;">
                            <p style="margin: 0;">No products found.</p>
                        </div>
                    </div>
                @endforelse
            </div>
            <div class="row" style="margin-top: 20px;">
                <div class="col-sm-12 text-center">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
