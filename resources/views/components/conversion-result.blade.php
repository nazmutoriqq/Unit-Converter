@props([
    'result' => null,
    'unitLabels' => [],
])

<section class="result-section" aria-live="polite" aria-label="Hasil konversi">
    @if (is_array($result) && isset($result['formatted_result']))
        @php
            $fromLabel = $unitLabels[$result['from_unit']] ?? $result['from_unit'];
            $toLabel = $unitLabels[$result['to_unit']] ?? $result['to_unit'];
        @endphp

        <div class="result-box has-result">
            <span class="text-muted">Hasil Konversi</span>
            <p class="result-value">
                {{ $result['input_value'] }} {{ $fromLabel }}
                =
                {{ $result['formatted_result'] }} {{ $toLabel }}
            </p>

            @if (isset($result['raw_result']) && (string) $result['raw_result'] !== (string) $result['formatted_result'])
                <p class="text-muted">
                    Nilai presisi penuh: {{ $result['raw_result'] }} {{ $toLabel }}
                </p>
            @endif
        </div>
    @else
        <div class="result-box">
            <strong>Belum Ada Hasil Konversi</strong>
            <p class="text-muted">
                Masukkan nilai, pilih satuan asal dan tujuan, lalu tekan tombol Konversi.
            </p>
        </div>
    @endif
</section>