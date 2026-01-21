<?php

namespace App\Livewire;

use App\Models\BloodPressure;
use Livewire\Component;

class RecordForm extends Component
{
    public int $systolic = 120;

    public int $diastolic = 80;

    public int $heart_rate = 70;

    public string $measured_at;

    public bool $saved = false;

    public function mount(): void
    {
        $this->measured_at = now()->format('Y-m-d\TH:i');
    }

    public function save(): void
    {
        $validated = $this->validate([
            'systolic' => 'required|integer|min:60|max:250',
            'diastolic' => 'required|integer|min:40|max:150',
            'heart_rate' => 'required|integer|min:30|max:220',
            'measured_at' => 'required|date',
        ]);

        BloodPressure::create([
            'systolic' => $validated['systolic'],
            'diastolic' => $validated['diastolic'],
            'heart_rate' => $validated['heart_rate'],
            'measured_at' => $validated['measured_at'],
        ]);

        $this->saved = true;
        $this->measured_at = now()->format('Y-m-d\TH:i');

        $this->dispatch('reading-saved');
    }

    public function render()
    {
        return view('livewire.record-form');
    }
}
