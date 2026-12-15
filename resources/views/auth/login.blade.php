@extends('layouts.app')

@section('title', 'Sign In — ATELIER VÉRON')

@section('content')
    <section class="max-w-md mx-auto px-6 py-16">
        <div class="border border-light-outline-variant bg-light-surface-bright p-8 flex flex-col gap-6">
            <div class="flex flex-col gap-1 border-b border-light-outline-variant pb-4">
                <span class="font-label text-label-sm uppercase text-light-on-surface-variant">Client &amp; Staff Access</span>
                <h1 class="font-headline text-headline-lg text-light-on-surface">Sign In</h1>
            </div>

            <form action="{{ route('login.attempt') }}" method="POST" class="flex flex-col gap-5">
                @csrf

                <div class="flex flex-col gap-1.5">
                    <label for="email" class="font-label text-label-sm uppercase text-light-on-surface">Email Address</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="border border-light-outline-variant bg-light-surface px-3 py-2.5 text-sm focus:border-light-on-surface focus:ring-0">
                    @error('email')
                        <span class="text-xs text-[#BA1A1A]">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="password" class="font-label text-label-sm uppercase text-light-on-surface">Password</label>
                    <input id="password" name="password" type="password" required class="border border-light-outline-variant bg-light-surface px-3 py-2.5 text-sm focus:border-light-on-surface focus:ring-0">
                    @error('password')
                        <span class="text-xs text-[#BA1A1A]">{{ $message }}</span>
                    @enderror
                </div>

                <label class="inline-flex items-center gap-2 text-sm text-light-on-surface-variant">
                    <input type="checkbox" name="remember" class="border-light-outline-variant">
                    <span>Remember me</span>
                </label>

                <button type="submit" class="w-full bg-light-primary text-light-on-primary py-3.5 font-label text-label-lg uppercase hover:bg-light-primary-container transition-colors">
                    Sign In
                </button>
            </form>

            <div class="pt-4 border-t border-light-outline-variant text-center text-sm text-light-on-surface-variant">
                New to Atelier Véron?
                <a href="{{ route('register') }}" class="text-light-on-surface underline ml-1">Create an account</a>
            </div>
        </div>
    </section>
@endsection
