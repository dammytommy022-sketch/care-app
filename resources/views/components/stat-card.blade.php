@props(['title', 'value', 'icon', 'color', 'iconColor'])

<div 
    class="group bg-white border border-slate-100 rounded-xl p-5 
           flex items-center justify-between shadow-sm
           transition-all duration-300 ease-out
           hover:-translate-y-1 hover:shadow-lg hover:border-slate-200
           cursor-pointer"
>
    <div>
        <p class="text-sm text-slate-500">{{ $title }}</p>
        <h3 class="text-2xl font-bold text-slate-900 mt-1">
            {{ $value }}
        </h3>
    </div>

    <div 
        class="h-12 w-12 rounded-xl {{ $color }} 
               flex items-center justify-center
               transition-all duration-300
               group-hover:scale-110"
    >
        <i data-lucide="{{ $icon }}" 
           class="w-6 h-6 {{ $iconColor }} transition-transform duration-300 group-hover:rotate-6">
        </i>
    </div>
</div>
