<?php

use App\Livewire\Chart;
use App\Livewire\History;
use App\Livewire\RecordForm;
use App\Models\BloodPressure;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('home page loads successfully', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
    $response->assertSee('BP Tracker');
});

test('record form component renders', function () {
    Livewire::test(RecordForm::class)
        ->assertSee('Record Blood Pressure')
        ->assertSee('Systolic')
        ->assertSee('Diastolic')
        ->assertSee('Heart Rate');
});

test('can save a blood pressure reading', function () {
    Livewire::test(RecordForm::class)
        ->set('systolic', 125)
        ->set('diastolic', 82)
        ->set('heart_rate', 72)
        ->set('measured_at', '2026-01-21T10:00')
        ->call('save')
        ->assertSet('saved', true);

    $this->assertDatabaseHas('blood_pressures', [
        'systolic' => 125,
        'diastolic' => 82,
        'heart_rate' => 72,
    ]);
});

test('validates blood pressure reading', function () {
    Livewire::test(RecordForm::class)
        ->set('systolic', 300)
        ->set('diastolic', 200)
        ->set('heart_rate', 10)
        ->call('save')
        ->assertHasErrors(['systolic', 'diastolic', 'heart_rate']);
});

test('history component shows readings', function () {
    BloodPressure::factory()->count(5)->create();

    Livewire::test(History::class)
        ->assertSee('mmHg')
        ->assertSee('bpm');
});

test('history shows empty state when no readings', function () {
    Livewire::test(History::class)
        ->assertSee('No readings yet');
});

test('can delete a reading from history', function () {
    $reading = BloodPressure::factory()->create();

    Livewire::test(History::class)
        ->call('delete', $reading->id);

    $this->assertDatabaseMissing('blood_pressures', ['id' => $reading->id]);
});

test('chart component renders', function () {
    Livewire::test(Chart::class)
        ->assertSee('Blood Pressure Trends');
});

test('chart shows empty state when no data', function () {
    Livewire::test(Chart::class)
        ->assertSee('No data to display');
});

test('chart aggregates data by day', function () {
    BloodPressure::factory()->create([
        'systolic' => 120,
        'diastolic' => 80,
        'measured_at' => now()->startOfDay(),
    ]);

    BloodPressure::factory()->create([
        'systolic' => 130,
        'diastolic' => 90,
        'measured_at' => now()->startOfDay()->addHours(2),
    ]);

    $component = Livewire::test(Chart::class);
    $chartData = $component->get('chartData');

    $todayKey = now()->format('Y-m-d');
    expect($chartData)->toHaveKey($todayKey);
    expect($chartData[$todayKey]['systolic'])->toBe(125.0);
    expect($chartData[$todayKey]['diastolic'])->toBe(85.0);
});
