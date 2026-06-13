@extends('layouts.app')
@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-body">
            <h4>Cryptography Operations</h4>
            <p class="alert alert-info">Status: {{ $status }}</p>

            <form method="GET" action="{{ route('cryptography') }}">
                <div class="mb-3">
                    <label>Data:</label>
                    <textarea name="data" class="form-control" rows="3">{{ $data }}</textarea>
                </div>

                <div class="mb-3">
                    <label>Operation:</label>
                    <select name="action" class="form-control">
                        @foreach(['Encrypt','Decrypt','Hash','Sign','Verify','KeySend','KeyReceive'] as $op)
                            <option {{ $action === $op ? 'selected' : '' }}>{{ $op }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label>Result / Signature (للـ Verify حط التوقيع هنا):</label>
                    <textarea name="result" class="form-control" rows="3">{{ $result }}</textarea>
                </div>

                <button class="btn btn-primary">Run</button>
            </form>
        </div>
    </div>
</div>
@endsection