@props(['count' => 6])
@for ($i = 0; $i < $count; $i++)
    <div class="card overflow-hidden" aria-hidden="true">
        <div class="skeleton aspect-[4/3] rounded-none"></div>
        <div class="space-y-3 p-4">
            <div class="skeleton h-3 w-1/3"></div>
            <div class="skeleton h-4 w-4/5"></div>
            <div class="skeleton h-4 w-1/4"></div>
            <div class="skeleton h-9 w-full rounded-lg"></div>
        </div>
    </div>
@endfor
