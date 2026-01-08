@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-white/5 border border-white/10 text-white placeholder:text-slate-400 focus:border-sky-400 focus:ring-sky-400 rounded-xl shadow-inner shadow-black/30']) }}>
