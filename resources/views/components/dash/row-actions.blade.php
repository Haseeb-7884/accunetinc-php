{{-- Edit and Delete at the end of a list row. `title` and `text` are used in the "are you sure?" question. --}}
@props(['item', 'delete', 'title', 'text'])

<div class="flex justify-end gap-1.5">
    <a href="?edit={{ $item->getKey() }}" data-swap class="btn h-8 rounded-lg border border-slate-200 px-3 text-xs font-bold text-slate-700 hover:bg-slate-50"><x-icon name="edit" />Edit</a>
    <x-dash.action
        :action="$delete" method="delete" class="h-8 rounded-lg border border-red-200 px-3 text-xs font-bold text-red-600 hover:bg-red-50"
        :confirm="['title' => 'Delete '.$title.'?', 'text' => $text, 'yes' => 'Delete', 'danger' => true]"
    ><x-icon name="trash" />Delete</x-dash.action>
</div>
