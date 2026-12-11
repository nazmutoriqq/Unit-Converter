@props([
    'categories' => [],
    'activeCategory' => null,
])

<nav class="category-nav" aria-label="Navigasi kategori konversi">
    <a
        href="{{ route('converter.index') }}"
        class="nav-link {{ $activeCategory === null ? 'is-active' : '' }}"
        @if ($activeCategory === null) aria-current="page" @endif
    >
        Beranda
    </a>

    @foreach ($categories as $categoryKey => $categoryLabel)
        <a
            href="{{ route('converter.show', ['category' => $categoryKey]) }}"
            class="nav-link {{ $activeCategory === $categoryKey ? 'is-active' : '' }}"
            @if ($activeCategory === $categoryKey) aria-current="page" @endif
        >
            {{ $categoryLabel }}
        </a>
    @endforeach
</nav>