@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="mx-auto w-full max-w-md rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6 md:p-8">
    <h1 class="text-2xl font-bold text-gray-900">Create an Account</h1>
    <p class="mt-2 text-sm text-gray-600">Register for your Training Institute account.</p>

    @if ($errors->any())
        <div class="mt-4 rounded-md border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mt-6">
            <label for="name" class="mb-2 block text-sm font-medium text-gray-700">Full Name</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                required
                class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
            >
        </div>

        <div class="mt-4">
            <label for="email" class="mb-2 block text-sm font-medium text-gray-700">Email Address</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                required
                class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
            >
        </div>

        <div class="mt-4">
            <label for="password" class="mb-2 block text-sm font-medium text-gray-700">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                required
                class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
            >
        </div>

        <div class="mt-4">
            <label for="password_confirmation" class="mb-2 block text-sm font-medium text-gray-700">Confirm Password</label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                required
                class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
            >
        </div>

        <button type="submit" class="mt-6 w-full cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700 sm:w-auto">Register</button>
    </form>

    <p class="mt-6 text-sm text-gray-600">
        Already have an account?
        <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-800">Login here</a>
    </p>
</div>
@endsection
