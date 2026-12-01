{{-- Product/category image, or a coloured placeholder with initials. Expects $item (model) and $alt. --}}
@if($item->image)
    <img src="{{ $item->imageUrl() }}" alt="{{ $alt }}" loading="lazy">
@else
    <div class="ph ph-{{ $item->id % 6 }}" aria-hidden="true">{{ collect(preg_split('/\s+/', trim($item->name)))->filter(fn ($w) => preg_match('/^\p{L}/u', $w))->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->join('') }}</div>
@endif
