<section class="card">
    <h1 class="page-title">Unit Converter</h1>

    <p class="page-subtitle">
        Pilih kategori untuk mulai mengonversi satuan.
    </p>

    <div class="category-grid">
        @foreach ($categories as $categoryKey => $categoryLabel)
            <a
                href="{{ route('converter.show', ['category' => $categoryKey]) }}"
                class="category-card"
            >
                <h2 class="category-card-title">{{ $categoryLabel }}</h2>

                <p class="category-card-desc">
                    Buka formulir konversi kategori ini.
                </p>

                <span class="category-card-cta">
                    Mulai Konversi &rarr;
                </span>
            </a>
        @endforeach
    </div>
</section>