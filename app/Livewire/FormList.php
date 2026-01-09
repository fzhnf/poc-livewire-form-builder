<?php

namespace App\Livewire;

use App\Models\Form;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class FormList extends Component
{
    public function deleteForm(int $id): void
    {
        Form::destroy($id);
    }

    public function render()
    {
        return view('livewire.form-list', [
            'forms' => Form::withCount('responses')->orderBy('updated_at', 'desc')->get(),
        ]);
    }
}
