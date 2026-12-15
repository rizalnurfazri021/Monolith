@extends('layouts.app')

@section('title', 'Checkout — ATELIER VÉRON')

@section('content')
    <section class="max-w-[1440px] mx-auto px-6 lg:px-12 py-12 lg:py-16 flex flex-col gap-10">
        <div class="border-b border-light-outline-variant pb-6">
            <span class="font-label text-label-sm uppercase text-light-on-surface-variant">Final Step</span>
            <h1 class="font-headline text-headline-lg text-light-on-surface">Checkout</h1>
        </div>

        <form action="{{ route('checkout.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            @csrf

            <div class="lg:col-span-7 border border-light-outline-variant bg-light-surface-bright p-6 lg:p-8 flex flex-col gap-6">
                <h2 class="font-headline text-headline-md text-light-on-surface border-b border-light-outline-variant pb-3">
                    Shipping &amp; Payment
                </h2>

                <div class="flex flex-col gap-1.5">
                    <label for="shipping_name" class="font-label text-label-sm uppercase text-light-on-surface">Recipient Name</label>
                    <input id="shipping_name" name="shipping_name" type="text" value="{{ old('shipping_name', auth()->user()->name) }}" required class="border border-light-outline-variant bg-light-surface px-3 py-2.5 text-sm focus:border-light-on-surface focus:ring-0">
                    @error('shipping_name')
                        <span class="text-xs text-[#BA1A1A]">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="shipping_phone" class="font-label text-label-sm uppercase text-light-on-surface">Phone Number</label>
                    <input id="shipping_phone" name="shipping_phone" type="text" value="{{ old('shipping_phone') }}" required placeholder="+62 812..." class="border border-light-outline-variant bg-light-surface px-3 py-2.5 text-sm focus:border-light-on-surface focus:ring-0">
                    @error('shipping_phone')
                        <span class="text-xs text-[#BA1A1A]">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="shipping_address" class="font-label text-label-sm uppercase text-light-on-surface">Shipping Address</label>
                    <textarea id="shipping_address" name="shipping_address" rows="3" required class="border border-light-outline-variant bg-light-surface px-3 py-2.5 text-sm focus:border-light-on-surface focus:ring-0">{{ old('shipping_address') }}</textarea>
                    @error('shipping_address')
                        <span class="text-xs text-[#BA1A1A]">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex flex-col gap-2">
                    <label class="font-label text-label-sm uppercase text-light-on-surface">Payment Method</label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <label class="border border-light-outline-variant p-4 flex items-center gap-3 cursor-pointer">
                            <input type="radio" name="payment_method" value="bank_transfer" @checked(old('payment_method', 'bank_transfer') === 'bank_transfer')>
                            <div>
                                <div class="font-title text-sm">Bank Transfer</div>
                                <div class="font-body text-xs text-light-on-surface-variant">Manual verification by Atelier Véron</div>
                            </div>
                        </label>
                        <label class="border border-light-outline-variant p-4 flex items-center gap-3 cursor-pointer">
                            <input type="radio" name="payment_method" value="cash_on_delivery" @checked(old('payment_method') === 'cash_on_delivery')>
                            <div>
                                <div class="font-title text-sm">Cash on Delivery</div>
                                <div class="font-body text-xs text-light-on-surface-variant">Pay upon courier arrival</div>
                            </div>
                        </label>
                    </div>
                    @error('payment_method')
                        <span class="text-xs text-[#BA1A1A]">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="notes" class="font-label text-label-sm uppercase text-light-on-surface">Order Notes (Optional)</label>
                    <textarea id="notes" name="notes" rows="2" class="border border-light-outline-variant bg-light-surface px-3 py-2.5 text-sm focus:border-light-on-surface focus:ring-0">{{ old('notes') }}</textarea>
                </div>
            </div>

            <aside class="lg:col-span-5 border border-light-outline-variant bg-light-surface-bright p-6 flex flex-col gap-5">
                <h2 class="font-headline text-headline-md text-light-on-surface border-b border-light-outline-variant pb-3">
                    Bag Summary ({{ $totalCount }})
                </h2>

                <div class="flex flex-col divide-y divide-light-outline-variant">
                    @foreach ($items as $item)
                        <div class="py-3 flex items-center justify-between gap-4 text-sm">
                            <div>
                                <div class="font-title">{{ $item['product']->brand }} — {{ $item['product']->name }}</div>
                                <div class="font-mono text-xs text-light-on-surface-variant">Size {{ $item['size'] }} × {{ $item['quantity'] }}</div>
                            </div>
                            <span class="font-mono tabular-nums">${{ number_format($item['subtotal'], 2) }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-light-outline-variant pt-4 flex items-center justify-between font-title text-title-md">
                    <span>Total Due</span>
                    <span class="font-mono tabular-nums">${{ number_format($total, 2) }}</span>
                </div>

                <button type="submit" class="w-full bg-light-primary text-light-on-primary py-4 font-label text-label-lg uppercase hover:bg-light-primary-container transition-colors">
                    Place Order
                </button>
            </aside>
        </form>
    </section>
@endsection
