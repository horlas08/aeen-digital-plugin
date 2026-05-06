<div>
    @if($count > 0)
        <span class="absolute -top-2 -right-2 bg-teal-500 text-white text-xs font-bold w-5 h-5 flex items-center justify-center rounded-full shadow-sm transform scale-100 transition-transform">
            {{ $count > 99 ? '99+' : $count }}
        </span>
    @endif
</div>
