<?php

namespace App\Livewire;

use App\Models\BloodPressure;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\On;
use Livewire\Component;

class History extends Component
{
    public Collection $readings;

    public function mount(): void
    {
        $this->loadReadings();
    }

    #[On('reading-saved')]
    public function loadReadings(): void
    {
        $this->readings = BloodPressure::query()
            ->orderByDesc('measured_at')
            ->limit(20)
            ->get();
    }

    public function delete(int $id): void
    {
        BloodPressure::destroy($id);
        $this->loadReadings();
        $this->dispatch('reading-deleted');
    }

    public function render()
    {
        return view('livewire.history');
    }
}
