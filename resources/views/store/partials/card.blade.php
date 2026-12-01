<article class="card">
    <a href="{{ route('product.show', $product) }}" class="img" tabindex="-1" aria-hidden="true">
        @include('store.partials.image', ['item' => $product, 'alt' => ''])
        @if(! $product->inStock())
            <span class="badge out">Out of stock</span>
        @elseif($product->discountPercent())
            <span class="badge">{{ $product->discountPercent() }}% off</span>
        @endif
    </a>
    <div class="body">
        <span class="cat-name">{{ $product->category->name }}</span>
        <h3><a href="{{ route('product.show', $product) }}">{{ $product->name }}</a></h3>
        <div class="price">
            <b>@inr($product->price)</b>
            @if($product->discountPercent())<s>@inr($product->compare_price)</s>@endif
        </div>
        @if($product->inStock() && $product->stock <= 5)<span class="low">Only {{ $product->stock }} left</span>@endif
        <form action="{{ route('cart.add', $product) }}" method="post" data-add-to-bag>
            @csrf
            <button class="btn small block {{ $product->inStock() ? 'soft' : 'ghost' }}" type="submit" @disabled(! $product->inStock())>
                {{ $product->inStock() ? 'Add to bag' : 'Sold out' }}
            </button>
        </form>
    </div>
</article>
