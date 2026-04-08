@extends('layouts.app')

@section('content')
@include('layouts.partials.navbar')

<section class="new-arrivals" style="padding-top: 120px; padding-bottom: 120px;">
    <div class="container">
        <div class="section-header">
            <h2>update product</h2>
        </div>
        <div class="row">
            <div class="col-sm-10 col-sm-offset-1 col-md-8 col-md-offset-2">
                <div class="single-new-arrival" style="padding: 35px; border: 1px solid #f0f2f7;">
                    <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        @if ($errors->any())
                            <div class="alert alert-danger" style="margin-bottom: 20px;">
                                <ul style="margin-bottom: 0; padding-left: 20px;">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <div class="form-group">
                            <label for="name">Product name</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $product->name) }}" required>
                        </div>
                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="4" required>{{ old('description', $product->description) }}</textarea>
                        </div>
                        <div class="form-group">
                            <label for="price">Price</label>
                            <input type="number" step="0.01" class="form-control" id="price" name="price" value="{{ old('price', $product->price) }}" required>
                        </div>
                        <div class="form-group">
                            <label for="image">Image upload</label>
                            <input type="file" class="form-control" id="image" name="image">
                        </div>
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label for="category">Category</label>
                            <select class="form-control" id="category" name="category" required>
                                <option value="chair" @selected(old('category', $product->category?->value ?? $product->category) === 'chair')>Chair</option>
                                <option value="table" @selected(old('category', $product->category?->value ?? $product->category) === 'table')>Table</option>
                                <option value="sofa" @selected(old('category', $product->category?->value ?? $product->category) === 'sofa')>Sofa</option>
                                <option value="lamp" @selected(old('category', $product->category?->value ?? $product->category) === 'lamp')>Lamp</option>
                            </select>
                        </div>
                        <button type="submit" class="btn-cart welcome-add-cart" style="border: 0;">Update Product</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
