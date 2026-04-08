@extends('layouts.app')

@section('content')
@include('layouts.partials.navbar')

<section class="new-arrivals" style="padding-top: 120px; padding-bottom: 120px;">
    <div class="container">
        <div class="section-header">
            <h2>register</h2>
        </div>

        @if (session('success'))
            <div class="alert alert-success" style="margin-bottom: 20px;">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger" style="margin-bottom: 20px;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row">
            <div class="col-sm-8 col-sm-offset-2 col-md-6 col-md-offset-3">
                <div class="single-new-arrival" style="padding: 35px; border: 1px solid #f0f2f7;">
                    <form method="POST" action="{{ route('register.store') }}">
                        @csrf
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" class="form-control" id="name" name="name" placeholder="Enter name" value="{{ old('name') }}" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email address</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Enter email" value="{{ old('email') }}" required>
                        </div>
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                        </div>
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label for="password_confirmation">Confirm Password</label>
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Confirm password" required>
                        </div>
                        <button type="submit" class="btn-cart welcome-add-cart" style="border: 0;">Register</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
