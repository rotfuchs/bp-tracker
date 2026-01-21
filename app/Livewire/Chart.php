<?php

namespace App\Livewire;

use App\Models\BloodPressure;
use Livewire\Attributes\On;
use Livewire\Component;

class Chart extends Component
{
    /** @var array<string, array{systolic: float, diastolic: float}> */
    public array $chartData = [];

    public function mount(): void
    {
        $this->loadChartData();
    }

    #[On('reading-saved')]
    #[On('reading-deleted')]
    public function loadChartData(): void
    {
        $readings = BloodPressure::query()
            ->selectRaw('DATE(measured_at) as date')
            ->selectRaw('AVG(systolic) as avg_systolic')
            ->selectRaw('AVG(diastolic) as avg_diastolic')
            ->groupByRaw('DATE(measured_at)')
            ->orderBy('date')
            ->limit(30)
            ->get();

        $this->chartData = $readings->mapWithKeys(fn ($reading) => [
            $reading->date => [
                'systolic' => round((float) $reading->avg_systolic, 0),
                'diastolic' => round((float) $reading->avg_diastolic, 0),
            ],
        ])->toArray();
    }

    public function render()
    {
        return view('livewire.chart');
    }
}
