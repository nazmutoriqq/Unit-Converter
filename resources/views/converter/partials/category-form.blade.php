@php
    $defaultFromUnit = $units[0] ?? '';
    $defaultToUnit = $units[1] ?? ($units[0] ?? '');

    $selectedFromUnit = old('from_unit', $defaultFromUnit);
    $selectedToUnit = old('to_unit', $defaultToUnit);
@endphp

<section class="card">
    <h1 class="page-title">{{ $heading['title'] }}</h1>

    <p class="page-subtitle">
        {{ $heading['description'] }}
    </p>

    @error('conversion')
        <div role="alert" class="alert-error">
            {{ $message }}
        </div>
    @enderror

    <form
        method="POST"
        action="{{ route('converter.convert', ['category' => $activeCategory]) }}"
        class="converter-form"
        novalidate
    >
        @csrf

        <div class="form-group">
            <label for="value" class="form-label">
                Nilai yang Akan Dikonversi
            </label>

            <input
                type="text"
                inputmode="decimal"
                id="value"
                name="value"
                class="form-control"
                value="{{ old('value') }}"
                placeholder="Contoh: 100 atau 25.5"
                @error('value')
                    aria-invalid="true"
                    aria-describedby="error-value"
                @enderror
            >

            @error('value')
                <p id="error-value" role="alert" class="field-error">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="from_unit" class="form-label">
                    Dari Satuan
                </label>

                <select
                    id="from_unit"
                    name="from_unit"
                    class="form-control"
                    @error('from_unit')
                        aria-invalid="true"
                        aria-describedby="error-from-unit"
                    @enderror
                >
                    @foreach ($units as $unit)
                        <option
                            value="{{ $unit }}"
                            @selected($selectedFromUnit === $unit)
                        >
                            {{ $unitLabels[$unit] ?? $unit }}
                        </option>
                    @endforeach
                </select>

                @error('from_unit')
                    <p id="error-from-unit" role="alert" class="field-error">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div class="form-group">
                <label for="to_unit" class="form-label">
                    Ke Satuan
                </label>

                <select
                    id="to_unit"
                    name="to_unit"
                    class="form-control"
                    @error('to_unit')
                        aria-invalid="true"
                        aria-describedby="error-to-unit"
                    @enderror
                >
                    @foreach ($units as $unit)
                        <option
                            value="{{ $unit }}"
                            @selected($selectedToUnit === $unit)
                        >
                            {{ $unitLabels[$unit] ?? $unit }}
                        </option>
                    @endforeach
                </select>

                @error('to_unit')
                    <p id="error-to-unit" role="alert" class="field-error">
                        {{ $message }}
                    </p>
                @enderror
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">
                Konversi
            </button>
        </div>
    </form>
</section>

<x-conversion-result
    :result="session('conversionResult')"
    :unit-labels="$unitLabels"
/>