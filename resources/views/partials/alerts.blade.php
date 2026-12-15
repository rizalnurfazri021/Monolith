@if (session('success'))
    <div class="max-w-[1440px] mx-auto px-6 lg:px-12 pt-4">
        <div role="status" class="border border-light-on-surface bg-light-surface-bright px-4 py-3 flex items-center justify-between gap-4">
            <span class="font-body text-sm text-light-on-surface">{{ session('success') }}</span>
        </div>
    </div>
@endif

@if (session('error'))
    <div class="max-w-[1440px] mx-auto px-6 lg:px-12 pt-4">
        <div role="alert" class="border border-[#BA1A1A] bg-[#FFDAD6]/40 px-4 py-3 flex items-center justify-between gap-4">
            <span class="font-body text-sm text-[#93000A]">{{ session('error') }}</span>
        </div>
    </div>
@endif

@if ($errors->any())
    <div class="max-w-[1440px] mx-auto px-6 lg:px-12 pt-4">
        <div role="alert" class="border border-[#BA1A1A] bg-[#FFDAD6]/40 px-4 py-3">
            <p class="font-label text-xs uppercase tracking-wider text-[#93000A] mb-1">Please correct the following errors:</p>
            <ul class="list-disc list-inside text-sm text-[#93000A] space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
