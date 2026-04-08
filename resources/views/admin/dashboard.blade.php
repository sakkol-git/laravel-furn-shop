@extends('layouts.app')

@section('content')
@include('layouts.partials.navbar')

<section class="feature" style="padding-top: 120px; padding-bottom: 120px;">
    <div class="container">
        <div class="section-header" style="text-align: left; margin-bottom: 30px;">
            <h2>admin dashboard</h2>
            <p style="margin-top: 10px; margin-bottom: 0;">Control products, monitor users, and manage your store in one place.</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success" style="margin-bottom: 20px;">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger" style="margin-bottom: 20px;">{{ session('error') }}</div>
        @endif

        <div class="row" style="margin-bottom: 25px;">
            <div class="col-sm-4">
                <div class="single-feature" style="padding: 28px; border: 1px solid #f0f2f7; background: #fff; border-radius: 6px;">
                    <p style="margin-bottom: 8px; text-transform: uppercase; font-size: 12px; letter-spacing: 1px;">Total Products</p>
                    <h2 style="margin: 0;">{{ number_format($stats['products']) }}</h2>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="single-feature" style="padding: 28px; border: 1px solid #f0f2f7; background: #fff; border-radius: 6px;">
                    <p style="margin-bottom: 8px; text-transform: uppercase; font-size: 12px; letter-spacing: 1px;">Registered Users</p>
                    <h2 style="margin: 0;">{{ number_format($stats['users']) }}</h2>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="single-feature" style="padding: 28px; border: 1px solid #f0f2f7; background: #fff; border-radius: 6px;">
                    <p style="margin-bottom: 8px; text-transform: uppercase; font-size: 12px; letter-spacing: 1px;">Admins</p>
                    <h2 style="margin: 0;">{{ number_format($stats['admins']) }}</h2>
                </div>
            </div>
        </div>

        <div class="row" style="margin-bottom: 25px;">
            <div class="col-sm-12">
                <div class="single-feature" style="padding: 22px; border: 1px solid #f0f2f7; display: flex; justify-content: space-between; align-items: center; background: #fff; border-radius: 6px;">
                    <div>
                        <h3 style="margin-top: 0; margin-bottom: 8px;">Product Management</h3>
                        <p style="margin: 0;">Create, update, and remove products with full admin control.</p>
                    </div>
                    <div style="white-space: nowrap;">
                        <a href="{{ route('products.create') }}" class="btn-cart welcome-add-cart" style="display: inline-block; border: 0; margin-right: 10px; border-radius: 4px;">Create Product</a>
                        <a href="{{ route('products.index') }}" class="btn-cart welcome-add-cart" style="display: inline-block; border: 0; border-radius: 4px;">View Catalog</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="single-feature" style="padding: 25px; border: 1px solid #f0f2f7; background: #fff; border-radius: 6px;">
            <h3 style="margin-top: 0; margin-bottom: 18px;">Recent Products</h3>
            <div class="table-responsive">
                <table class="table table-bordered" style="margin-bottom: 0;">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($recentProducts as $product)
                        <tr>
                            <td>{{ $product->id }}</td>
                            <td>{{ $product->name }}</td>
                            <td>{{ ucfirst($product->category?->value ?? (string) $product->category) }}</td>
                            <td>${{ number_format((float) $product->price, 2) }}</td>
                            <td>{{ $product->created_at?->format('M d, Y') }}</td>
                            <td>
                                <a href="{{ route('products.show', $product) }}">View</a>
                                |
                                <a href="{{ route('products.edit', $product) }}">Edit</a>
                                |
                                <a href="{{ route('products.create') }}">Create New</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">No products available yet.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection
