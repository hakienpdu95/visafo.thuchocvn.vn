{{-- Ảnh placeholder khi sản phẩm chưa có ảnh / ảnh lỗi: logo VISAFO màu gốc trên nền xanh – cam nhạt. Biến: $size ('lg' = khung ảnh chính, 'sm' = ô sản phẩm liên quan). --}}
<div class="flex h-full w-full flex-col items-center justify-center bg-gradient-to-br from-green-50 via-white to-orange-50">
    <img src="{{ asset('images/visafo-mark.png') }}" alt="" aria-hidden="true"
         class="{{ ($size ?? 'lg') === 'lg' ? 'h-28 w-28' : 'h-8 w-8' }} object-contain opacity-80 drop-shadow-sm">
    @if(($size ?? 'lg') === 'lg')
    <p class="mt-4 max-w-[85%] text-center leading-snug text-balance">
        <span class="block text-[11px] font-medium uppercase tracking-wider text-green-700/60">Sản phẩm được cung cấp bởi</span>
        <span class="mt-1 block text-sm font-semibold text-green-800">{{ config('trace.company_legal_name') ?: 'Công ty cổ phần thực phẩm Visafo' }}</span>
    </p>
    @endif
</div>
