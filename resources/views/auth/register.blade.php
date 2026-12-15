@extends('layouts.app')

@section('title', 'Create Account — ATELIER VÉRON')

@section('content')
    <section class="max-w-md mx-auto px-6 py-16">
        <div class="border border-light-outline-variant bg-light-surface-bright p-8 flex flex-col gap-6">
            <div class="flex flex-col gap-1 border-b border-light-outline-variant pb-4">
                <span class="font-label text-label-sm uppercase text-light-on-surface-variant">New Client</span>
                <h1 class="font-headline text-headline-lg text-light-on-surface">Create Account</h1>
            </div>

            <form action="{{ route('register.store') }}" method="POST" class="flex flex-col gap-5">
                @csrf

                <div class="flex flex-col gap-1.5">
                    <label for="name" class="font-label text-label-sm uppercase text-light-on-surface">Full Name</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required class="border border-light-outline-variant bg-light-surface px-3 py-2.5 text-sm focus:border-light-on-surface focus:ring-0">
                    @error('name')
                        <span class="text-xs text-[#BA1A1A]">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="email" class="font-label text-label-sm uppercase text-light-on-surface">Email Address</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required class="border border-light-outline-variant bg-light-surface px-3 py-2.5 text-sm focus:border-light-on-surface focus:ring-0">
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

                <div class="flex flex-col gap-1.5">
                    <label for="password_confirmation" class="font-label text-label-sm uppercase text-light-on-surface">Confirm Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required class="border border-light-outline-variant bg-light-surface px-3 py-2.5 text-sm focus:border-light-on-surface focus:ring-0">
                </div>

                <button type="submit" class="w-full bg-light-primary text-light-on-primary py-3.5 font-label text-label-lg uppercase hover:bg-light-primary-container transition-colors">
                    Register
                </button>
            </form>

            <div class="pt-4 border-t border-light-outline-variant text-center text-sm text-light-on-surface-variant">
                Already have an account?
                <a href="{{ route('login') }}" class="text-light-on-surface underline ml-1">Sign in</a>
            </div>
        </div>
    </section>
@endsection
