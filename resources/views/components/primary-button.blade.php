
<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-[#C9A227] border border-[#C9A227] rounded-md font-semibold text-xs text-black uppercase tracking-widest hover:bg-[#B58D1C] hover:border-[#B58D1C] focus:bg-[#B58D1C] active:bg-[#A67F15] focus:outline-none focus:ring-2 focus:ring-[#C9A227] focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
