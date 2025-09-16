@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Two-Factor Authentication</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('two-factor.verify') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="code">Enter the 2FactorA code</label>
            <input type="text" id="code" name="code" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Verify</button>
    </form>

    <hr>

    @if(auth()->user()->two_factor_enabled)
        <form action="{{ route('two-factor.disable') }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Disable Two-Factor Authentication</button>
        </form>
    @else
        <form action="{{ route('two-factor.enable') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-success">Enable Two-Factor Authentication</button>
        </form>
    @endif
</div>
@endsection
