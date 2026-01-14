@extends('assets/layouts')

@section('title', 'System')

@section('content_title', 'System')

@section('content')
    <div class="grid mb-8 border border-gray-200 rounded-lg shadow-sm bg-gray-800 grid-cols-1 h-full">
        <figure class="flex flex-col p-8 border rounded-t-lg bg-gray-800 border-gray-700">
            <blockquote class="max-w-2xl mx-auto mb-4 text-gray-400">
                <div class="text-center text-lg font-semibold text-center text-white">
                    <a href="{{ url('/listuser') }}" class="my-4 cursor-pointer block">
                        User
                    </a>
                    <a href="{{ url('/listbrands') }}" class="my-4 cursor-pointer block">
                        Setting
                    </a>
                </div>
            </blockquote>
        </figure>
    </div>
@endsection
