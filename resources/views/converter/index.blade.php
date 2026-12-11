@extends('layouts.app')

@section('title', $activeCategory
    ? (($categories[$activeCategory] ?? ucfirst($activeCategory)) . ' - Unit Converter')
    : 'Unit Converter - Aplikasi Konversi Satuan'
)

@section('content')
    @if ($activeCategory === null)
        @include('converter.partials.home', [
            'categories' => $categories,
        ])
    @else
        @include('converter.partials.category-form', [
    'activeCategory' => $activeCategory,
    'categories' => $categories,
    'units' => $units,
    'unitLabels' => $unitLabels,
    'result' => session('conversionResult'),
    'heading' => [
        'title' => $categories[$activeCategory] ?? ucfirst($activeCategory),
        'description' => 'Masukkan nilai dan pilih satuan untuk melakukan konversi.',
    ],
])
    @endif
@endsection