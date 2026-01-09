<?php

namespace App\Livewire;

use App\Models\Form;
use App\Models\FormResponse;
use App\FormBuilder\FieldTypes;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class FormViewer extends Component
{
    public Form $form;
    public array $data = [];
    public array $errors = [];
    public bool $submitted = false;

    public int $currentPageIndex = 0;

    public function mount(Form $form): void
    {
        $this->form = $form;
        
        // Ensure form has pages structure or wrap in single page (migration)
        if (!empty($this->form->components) && ($this->form->components[0]['type'] ?? '') !== 'page') {
            $oldComponents = $this->form->components;
            $tempSchema = $this->form->schema;
            $tempSchema['components'] = [
                FieldTypes::createComponent('page', [
                    'label' => 'Page 1',
                    'components' => $oldComponents
                ])
            ];
            $this->form->schema = $tempSchema;
        }
        
        $this->initializeData();
    }

    private function initializeData(): void
    {
        // Recursively initialize
        $this->initializeComponents($this->form->components);
    }
    
    private function initializeComponents(array $components): void
    {
        foreach ($components as $component) {
            $config = FieldTypes::get($component['type']);
            
            if ($config && ($config['keyed'] ?? false)) {
                $key = $component['key'];
                // Handle dynamic lists
                if ($config['isRepeatable'] ?? false) {
                    if (!isset($this->data[$key])) {
                        $defaultReps = $component['defaultRepetitions'] ?? 1;
                        $this->data[$key] = array_fill(0, $defaultReps, []);
                    }
                } else {
                    if (!isset($this->data[$key])) {
                        $this->data[$key] = $component['defaultValue'] ?? $config['emptyValue'];
                    }
                }
            }
            
            // Recurse into containers
            if (!empty($component['components'])) {
                $this->initializeComponents($component['components']);
            }
        }
    }

    /**
     * Add a new item to a dynamic list
     */
    public function addDynamicListItem(string $key): void
    {
        if (!isset($this->data[$key])) {
            $this->data[$key] = [];
        }
        $this->data[$key][] = [];
    }

    /**
     * Get current page component
     */
    public function getCurrentPageProperty(): array
    {
        return $this->form->components[$this->currentPageIndex] ?? [];
    }
    
    /**
     * Total pages
     */
    public function getTotalPagesProperty(): int
    {
        return count($this->form->components ?? []);
    }

    public function nextStep(): void
    {
        if ($this->validatePage($this->currentPageIndex)) {
            if ($this->currentPageIndex < $this->totalPages - 1) {
                $this->currentPageIndex++;
                $this->errors = [];
            }
        }
    }
    
    public function previousStep(): void
    {
        if ($this->currentPageIndex > 0) {
            $this->currentPageIndex--;
            $this->errors = [];
        }
    }

    private function validatePage(int $pageIndex): bool
    {
        $this->errors = [];
        $page = $this->form->components[$pageIndex] ?? null;
        
        if ($page) {
            $this->validateComponents($page['components'] ?? []);
        }
        
        return empty($this->errors);
    }
    
    private function validateComponents(array $components): void
    {
        foreach ($components as $component) {
            if ($this->isFieldHidden($component)) {
                continue;
            }

            $config = FieldTypes::get($component['type']);
            
            // Validate keyed fields
            if ($config && ($config['keyed'] ?? false)) {
                $key = $component['key'];
                $value = $this->data[$key] ?? null;
                $isRequired = $component['validate']['required'] ?? false;

                if ($isRequired) {
                    $isEmpty = $value === null || $value === '' || $value === [] || $value === false;
                    if ($isEmpty) {
                        $this->errors[$key] = ['This field is required'];
                    }
                }
            }
            
            // Recurse
            if (!empty($component['components'])) {
                $this->validateComponents($component['components']);
            }
        }
    }

    /**
     * Check if a field should be hidden based on conditional logic
     */
    public function isFieldHidden(array $component): bool
    {
        if (!isset($component['conditional']['hide'])) {
            return false;
        }

        $expression = $component['conditional']['hide'];
        return $this->evaluateCondition($expression);
    }

    /**
     * Simple expression evaluator for conditional logic
     * Supports: key == 'value', key != 'value', key == value
     */
    private function evaluateCondition(string $expression): bool
    {
        // Handle AND conditions
        if (str_contains($expression, '&&')) {
            $parts = explode('&&', $expression);
            foreach ($parts as $part) {
                if (!$this->evaluateCondition(trim($part))) {
                    return false;
                }
            }
            return true;
        }

        // Handle OR conditions
        if (str_contains($expression, '||')) {
            $parts = explode('||', $expression);
            foreach ($parts as $part) {
                if ($this->evaluateCondition(trim($part))) {
                    return true;
                }
            }
            return false;
        }

        // Parse single condition
        // Match: key != 'value' or key == 'value'
        if (preg_match("/(\w+)\s*(!=|==)\s*'([^']+)'/", $expression, $matches)) {
            $key = $matches[1];
            $operator = $matches[2];
            $compareValue = $matches[3];
            $currentValue = $this->data[$key] ?? null;

            if ($operator === '==') {
                return $currentValue === $compareValue;
            } else {
                return $currentValue !== $compareValue;
            }
        }

        // Match without quotes: key != value
        if (preg_match("/(\w+)\s*(!=|==)\s*(\w+)/", $expression, $matches)) {
            $key = $matches[1];
            $operator = $matches[2];
            $compareValue = $matches[3];
            $currentValue = $this->data[$key] ?? null;

            if ($operator === '==') {
                return $currentValue == $compareValue;
            } else {
                return $currentValue != $compareValue;
            }
        }

        return false;
    }

    public function submit(): void
    {
        // Validate current page first
        if (!$this->validatePage($this->currentPageIndex)) {
            return;
        }
        
        // Save response
        FormResponse::create([
            'form_id' => $this->form->id,
            'data' => $this->data,
            'submitted_at' => now(),
        ]);

        $this->submitted = true;
    }

    public function render()
    {
        return view('livewire.form-viewer');
    }
}
