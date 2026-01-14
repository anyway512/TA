@extends('assets/layouts')

@section('title', 'Master Data')

@section('content_title', 'Master Data')

@section('content')
<div class="grid mb-8 border border-gray-200 rounded-lg shadow-sm bg-gray-800 grid-cols-2 h-full">
    <figure class="flex flex-col p-8 border rounded-t-lg bg-gray-800 border-gray-700">
        <blockquote class="max-w-2xl mx-auto mb-4 text-gray-400">
            <h3 class="text-lg font-semibold text-center text-white">Brand</h3>
            <div class="text-left">
                <a href="{{ url('/addbrand') }}" class="my-4 cursor-pointer block">
                    Add New Brand
                </a>
                <a href="{{ url('/listbrands') }}" class="my-4 cursor-pointer block">
                    <p class="my-4">List Brand</p>
                </a>
            </div>
        </blockquote>
    </figure>
    <figure class="flex flex-col p-8 border rounded-t-lg bg-gray-800 border-gray-700">
        <blockquote class="max-w-2xl mx-auto mb-4 text-gray-400">
            <h3 class="text-lg font-semibold text-center text-white">Category</h3>
            <div class="text-left">
                <a href="{{ url('/addcategory') }}" class="my-4 cursor-pointer block">
                    Add New Category
                </a>
                <a href="{{ url('/listcategory') }}" class="my-4 cursor-pointer block">
                    <p class="my-4">List Category</p>
                </a>
            </div>
        </blockquote>
    </figure>
    <figure class="flex flex-col p-8 border rounded-t-lg bg-gray-800 border-gray-700">
        <blockquote class="max-w-2xl mx-auto mb-4 text-gray-400">
            <h3 class="text-lg font-semibold text-center text-white">Product</h3>
            <div class="text-left">
                <a href="{{ url('/addproduct') }}" class="my-4 cursor-pointer block">
                    Add New Product
                </a>
                <a href="{{ url('/listproduct') }}" class="my-4 cursor-pointer block">
                    <p class="my-4">List Product</p>
                </a>
            </div>
        </blockquote>
    </figure>
    <figure class="flex flex-col p-8 border rounded-t-lg bg-gray-800 border-gray-700">
        <blockquote class="max-w-2xl mx-auto mb-4 text-gray-400">
            <h3 class="text-lg font-semibold text-center text-white">Service</h3>
            <div class="text-left">
                <a href="{{ url('/addservice') }}" class="my-4 cursor-pointer block">
                    Add New Service
                </a>
                <a href="{{ url('/listservice') }}" class="my-4 cursor-pointer block">
                    <p class="my-4">List Service</p>
                </a>
            </div>
        </blockquote>
    </figure>
</div>

@endsection
@section('scripts')
@endsection