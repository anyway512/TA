@extends('assets/layouts')

@section('title', 'Home')

@section('content_title', 'Hai')

@section('content')
    <h1>Welcome to the HomePage</h1>

    @if(isset($message))
        <div style="padding: 10px; margin-top: 20px; border: 1px solid {{ $status == 'success' ? 'green' : 'red' }}; color: {{ $status == 'success' ? 'green' : 'red' }};">
            {{ $message }}
        </div>
    @endif
@endsection
