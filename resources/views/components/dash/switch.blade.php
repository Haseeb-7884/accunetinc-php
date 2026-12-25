{{-- On/off switch that saves right away. --}}
@props(['action', 'on', 'label'])

<x-dash.action :action="$action" role="switch" :aria-checked="$on ? 'true' : 'false'" :aria-label="$label" class="relative h-6 w-11 rounded-full transition-colors {{ $on ? 'bg-green-500' : 'bg-slate-300' }}">
    <span class="absolute top-0.5 h-5 w-5 rounded-full bg-white shadow transition-all {{ $on ? 'left-[22px]' : 'left-0.5' }}"></span>
</x-dash.action>
