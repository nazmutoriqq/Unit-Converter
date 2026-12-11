<?php

namespace Tests\Feature;

use Tests\TestCase;

class UnitConverterFeatureTest extends TestCase
{
    public function test_home_page_loads_and_displays_all_categories(): void
    {
        $response = $this->get(route('converter.index'));

        $response->assertStatus(200);
        $response->assertSee('Unit Converter');
        $response->assertSee('Panjang (Length)');
        $response->assertSee('Berat (Weight)');
        $response->assertSee('Suhu (Temperature)');

        $response->assertSee(
            route('converter.show', ['category' => 'length']),
            false
        );

        $response->assertSee(
            route('converter.show', ['category' => 'weight']),
            false
        );

        $response->assertSee(
            route('converter.show', ['category' => 'temperature']),
            false
        );
    }

    public function test_each_category_page_loads_with_appropriate_units_and_initial_empty_result_state(): void
    {
        $lengthResponse = $this->get(
            route('converter.show', ['category' => 'length'])
        );

        $lengthResponse->assertStatus(200);
         $lengthResponse->assertSee('Panjang (Length)');
        $lengthResponse->assertSee('Millimeter (mm)');
        $lengthResponse->assertSee('Mile (mi)');
        $lengthResponse->assertDontSee('Kilogram (kg)');
        $lengthResponse->assertSee('Belum Ada Hasil Konversi');
        $lengthResponse->assertSee('name="_token"', false);

        $weightResponse = $this->get(
            route('converter.show', ['category' => 'weight'])
        );

        $weightResponse->assertStatus(200);
        $weightResponse->assertSee('Berat (Weight)');
        $weightResponse->assertSee('Kilogram (kg)');
        $weightResponse->assertSee('Pound (lb)');
        $weightResponse->assertDontSee('Celsius (°C)');

        $tempResponse = $this->get(
            route('converter.show', ['category' => 'temperature'])
        );

        $tempResponse->assertStatus(200);
        $tempResponse->assertSee('Suhu (Temperature)');
        $tempResponse->assertSee('Celsius (°C)');
        $tempResponse->assertSee('Fahrenheit (°F)');
        $tempResponse->assertSee('Kelvin (K)');
        $tempResponse->assertDontSee('Meter (m)');
    }

    public function test_valid_length_conversion_displays_accurate_result_and_retains_form_inputs(): void
    {
        $response = $this->followingRedirects()
            ->from(route('converter.show', ['category' => 'length']))
            ->post(route('converter.convert', ['category' => 'length']), [
                'value' => '2.5',
                'from_unit' => 'km',
                'to_unit' => 'm',
            ]);

        $response->assertStatus(200);
        $response->assertSee('2.5 Kilometer (km)');
        $response->assertSee('2500 Meter (m)');
        $response->assertSee('value="2.5"', false);
        $response->assertDontSee('Belum Ada Hasil Konversi');
    }

    public function test_valid_weight_and_temperature_conversions_including_zero_and_negative_values(): void
    {
        $weightResponse = $this->followingRedirects()
            ->post(route('converter.convert', ['category' => 'weight']), [
                'value' => '1',
                'from_unit' => 'pound',
                'to_unit' => 'g',
            ]);

        $weightResponse->assertSee('1 Pound (lb)');
        $weightResponse->assertSee('453.59237 Gram (g)');
        $weightResponse->assertSee('1 Pound (lb)');
        $weightResponse->assertSee('453.59237 Gram (g)');

        $tempResponse = $this->followingRedirects()
            ->post(route('converter.convert', ['category' => 'temperature']), [
                'value' => '-40',
                'from_unit' => 'celsius',
                'to_unit' => 'fahrenheit',
            ]);

        $tempResponse->assertStatus(200);
        $tempResponse->assertSee('-40 Celsius (°C)');
        $tempResponse->assertSee('-40 Fahrenheit (°F)');

        $zeroResponse = $this->followingRedirects()
            ->post(route('converter.convert', ['category' => 'length']), [
                'value' => '0',
                'from_unit' => 'm',
                'to_unit' => 'km',
            ]);

        $zeroResponse->assertStatus(200);
        $zeroResponse->assertSee('0 Meter (m)');
        $zeroResponse->assertSee('0 Kilometer (km)');
    }

    public function test_invalid_inputs_are_rejected_and_validation_messages_are_rendered_on_form(): void
    {
        $emptyResponse = $this->followingRedirects()
            ->post(route('converter.convert', ['category' => 'length']), [
                'value' => '',
                'from_unit' => 'm',
                'to_unit' => 'km',
            ]);

        $emptyResponse->assertStatus(200);
        $emptyResponse->assertSee('Nilai yang akan dikonversi wajib diisi.');
        $emptyResponse->assertSee('Belum Ada Hasil Konversi');

        $textResponse = $this->followingRedirects()
            ->post(route('converter.convert', ['category' => 'length']), [
                'value' => 'bukan-angka',
                'from_unit' => 'm',
                'to_unit' => 'km',
            ]);

        $textResponse->assertStatus(200);
        $textResponse->assertSee('Nilai yang dimasukkan harus berupa angka yang valid.');
        $textResponse->assertSee('value="bukan-angka"', false);

        $negativeLength = $this->followingRedirects()
            ->post(route('converter.convert', ['category' => 'length']), [
                'value' => '-10',
                'from_unit' => 'm',
                'to_unit' => 'cm',
            ]);

        $negativeLength->assertStatus(200);
        $negativeLength->assertSee(
            'Nilai panjang tidak boleh bernilai negatif (minimal 0).'
        );

        $negativeWeight = $this->followingRedirects()
            ->post(route('converter.convert', ['category' => 'weight']), [
                'value' => '-0.5',
                'from_unit' => 'kg',
                'to_unit' => 'g',
            ]);

        $negativeWeight->assertStatus(200);
        $negativeWeight->assertSee(
            'Nilai berat tidak boleh bernilai negatif (minimal 0).'
        );

        $infiniteResponse = $this->followingRedirects()
            ->post(route('converter.convert', ['category' => 'length']), [
                'value' => '1e309',
                'from_unit' => 'm',
                'to_unit' => 'km',
            ]);

        $infiniteResponse->assertStatus(200);
        $infiniteResponse->assertSee(
            'Nilai yang dimasukkan terlalu besar untuk diproses.'
        );
    }

    public function test_temperature_below_absolute_zero_is_rejected_for_all_scales(): void
    {
        $celsiusResp = $this->followingRedirects()
            ->post(route('converter.convert', ['category' => 'temperature']), [
                'value' => '-273.16',
                'from_unit' => 'celsius',
                'to_unit' => 'kelvin',
            ]);

        $celsiusResp->assertStatus(200);
        $celsiusResp->assertSee(
            'Nilai suhu tidak boleh berada di bawah nol mutlak (-273.15 Celsius).'
        );

        $fahrenheitResp = $this->followingRedirects()
            ->post(route('converter.convert', ['category' => 'temperature']), [
                'value' => '-459.68',
                'from_unit' => 'fahrenheit',
                'to_unit' => 'celsius',
            ]);

        $fahrenheitResp->assertStatus(200);
        $fahrenheitResp->assertSee(
            'Nilai suhu tidak boleh berada di bawah nol mutlak (-459.67 Fahrenheit).'
        );

        $kelvinResp = $this->followingRedirects()
            ->post(route('converter.convert', ['category' => 'temperature']), [
                'value' => '-0.01',
                'from_unit' => 'kelvin',
                'to_unit' => 'celsius',
            ]);

        $kelvinResp->assertStatus(200);
        $kelvinResp->assertSee(
            'Nilai suhu tidak boleh berada di bawah nol mutlak (0 Kelvin).'
        );
    }

    public function test_unknown_category_or_invalid_units_do_not_cause_unhandled_server_errors(): void
    {
        $this->get('/converter/volume')->assertStatus(404);

        $this->post('/converter/volume', [
            'value' => '10',
            'from_unit' => 'liter',
            'to_unit' => 'ml',
        ])->assertStatus(404);

        $invalidUnitResp = $this->followingRedirects()
            ->post(route('converter.convert', ['category' => 'length']), [
                'value' => '10',
                'from_unit' => 'kg',
                'to_unit' => 'satuan_asing',
            ]);

        $invalidUnitResp->assertStatus(200);
        $invalidUnitResp->assertSee(
            'Satuan asal tidak valid untuk kategori yang dipilih.'
        );
        $invalidUnitResp->assertSee(
            'Satuan tujuan tidak valid untuk kategori yang dipilih.'
        );
        $invalidUnitResp->assertDontSee('InvalidArgumentException');
    }
}