@extends('layouts.guest')

@section('content')
<div class="w-full max-w-md">
    <div class="text-center mb-8">
        <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4 shadow-lg">
            <i data-lucide="key-round" class="w-8 h-8 text-white"></i>
        </div>
    </div>

    <div class="bg-white/80 backdrop-blur-lg rounded-2xl shadow-2xl p-8 space-y-8 hover:shadow-xl transition-all duration-500">
        <div class="text-center">
            <h2 class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Forgot Password?</h2>
            <p class="text-gray-500 mt-2">Enter your email to get reset link</p>
        </div>

        @if (session('status'))
            <div class="bg-green-100 text-green-700 px-4 py-3 rounded-lg text-sm">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
            @csrf
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                <div class="relative">
                    <i data-lucide="mail" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 w-5 h-5"></i>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                        class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 bg-white/50 transition-all">
                </div>
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 rounded-xl shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition">
                Send Reset Link
            </button>
        </form>

        <p class="text-center text-sm text-gray-600">
            <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-800 font-semibold transition flex items-center justify-center gap-2">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Back to Login
            </a>
        </p>
    </div>
</div>
@endsection
