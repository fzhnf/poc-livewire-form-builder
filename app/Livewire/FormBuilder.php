<?php

namespace App\Livewire;

use App\Models\Form;
use App\FormBuilder\FieldTypes;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;

#[Layout('layouts.app')]
class FormBuilder extends Component
{
    #[Url]
    public ?int $formId = null;
    
    public ?Form $form = null;
    public array $schema = [];
    
    // Form properties
    public string $formName = '';
    public string $formDescription = '';
    public bool $formIsActive = false;
    
    // Editor state
    public int $activePageIndex = 0;
    public ?string $selectedFieldId = null;
    public array $selectedField = [];
    public bool $showFieldEditor = false;
    
    // Field being edited
    public string $fieldLabel = '';
    public string $fieldKey = '';
    public string $fieldDescription = '';
    public string $fieldText = '';
    public bool $fieldRequired = false;
    public array $fieldValues = [];
    
    // Conditional logic (visual builder)
    public bool $hasCondition = false;
    public string $conditionField = '';
    public string $conditionOperator = '==';
    public string $conditionValue = '';

    public function mount(): void
    {
        if ($this->formId) {
            $this->loadForm($this->formId);
        }
    }

    public function loadForm(int $id): void
    {
        $this->form = Form::find($id);
        if ($this->form) {
            $this->formId = $id;
            $this->schema = $this->form->schema;
            $this->formName = $this->form->name;
            $this->formDescription = $this->form->description ?? '';
            $this->formIsActive = $this->form->is_active;
            
            // Migrate old schema: wrap root components in a page if they aren't pages
            if (!empty($this->schema['components']) && ($this->schema['components'][0]['type'] ?? '') !== 'page') {
                $oldComponents = $this->schema['components'];
                $this->schema['components'] = [
                    FieldTypes::createComponent('page', [
                        'label' => 'Page 1',
                        'components' => $oldComponents
                    ])
                ];
            }
            
            $this->activePageIndex = 0;
            $this->clearSelection();
        }
    }

    public function createForm(): void
    {
        $this->form = Form::create([
            'name' => 'New Form',
            'description' => '',
            'schema' => [
                'type' => 'default',
                'schemaVersion' => 1,
                'components' => [
                    FieldTypes::createComponent('page', ['label' => 'Page 1'])
                ],
            ],
        ]);
        $this->loadForm($this->form->id);
    }

    public function saveForm(): void
    {
        if (!$this->form) return;

        $this->form->update([
            'name' => $this->formName,
            'description' => $this->formDescription,
            'is_active' => $this->formIsActive,
            'schema' => $this->schema,
        ]);

        session()->flash('message', 'Form saved!');
    }
    
    // Page Management
    
    public function addPage(): void
    {
        $this->schema['components'][] = FieldTypes::createComponent('page', [
            'label' => 'Page ' . (count($this->schema['components']) + 1)
        ]);
        $this->activePageIndex = count($this->schema['components']) - 1;
    }
    
    public function deletePage(int $index): void
    {
        if (count($this->schema['components']) <= 1) return; // Prevent deleting last page
        
        array_splice($this->schema['components'], $index, 1);
        
        if ($this->activePageIndex >= count($this->schema['components'])) {
            $this->activePageIndex = count($this->schema['components']) - 1;
        }
    }
    
    public function selectPage(int $index): void
    {
        $this->activePageIndex = $index;
        $this->clearSelection();
    }
    
    public function getActivePageProperty(): array
    {
        return $this->schema['components'][$this->activePageIndex] ?? [];
    }

    public function addField(string $type, ?string $parentId = null): void
    {
        if (!$this->form) return;

        // Determine target Parent
        // If parentId is not null, use it.
        // If parentId is null, CHECK selected field.
        // If selected field is a container, use it as default parent.
        if (!$parentId && $this->selectedField) {
             $config = FieldTypes::get($this->selectedField['type']);
             if ($config['isContainer'] ?? false) {
                 $parentId = $this->selectedField['id'];
             }
        }

        // Get config for NEW component
        $newConfig = FieldTypes::get($type);
        $isContainer = $newConfig['isContainer'] ?? false;
        
        // CONSTRAINT: If adding to Page Root (parentId is null) -> Must be a Container OR Presentation element
        if (!$parentId && !$isContainer && !in_array($type, ['text', 'separator'])) {
             session()->flash('error', 'Strict Mode: Only Sections (Groups/Dynamic Lists) and Presentation elements (Text/Separator) can be placed directly on a Page.');
             return; 
        }

        $component = FieldTypes::createComponent($type);
        
        if ($parentId) {
            // Add to container (nested in page)
            $this->addToContainer($parentId, $component);
        } else {
            // Add to active page root
            $this->schema['components'][$this->activePageIndex]['components'][] = $component;
        }
        
        $this->selectField($component['id']);
    }

    /**
     * Add a component to a container's components array
     */
    private function addToContainer(string $parentId, array $component): void
    {
        // Recursively search in active page
        $this->addToNestedContainer($this->schema['components'][$this->activePageIndex]['components'], $parentId, $component);
    }
    
    private function addToNestedContainer(array &$components, string $parentId, array $component): bool
    {
        foreach ($components as &$item) {
            if ($item['id'] === $parentId) {
                if (!isset($item['components'])) {
                    $item['components'] = [];
                }
                $item['components'][] = $component;
                return true;
            }
            
            if (isset($item['components']) && $this->addToNestedContainer($item['components'], $parentId, $component)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Remove a field from a container
     */
    public function removeFromContainer(string $parentId, string $childId): void
    {
        $this->removeFromNestedContainer($this->schema['components'][$this->activePageIndex]['components'], $parentId, $childId);
    }
    
    private function removeFromNestedContainer(array &$components, string $parentId, string $childId): bool
    {
        foreach ($components as &$item) {
            if ($item['id'] === $parentId && isset($item['components'])) {
                $item['components'] = array_values(
                    array_filter($item['components'], fn($c) => $c['id'] !== $childId)
                );
                return true;
            }
            
            if (isset($item['components']) && $this->removeFromNestedContainer($item['components'], $parentId, $childId)) {
                return true;
            }
        }
        return false;
    }

    public function selectField(string $id): void
    {
        $this->selectedFieldId = $id;
        $this->findAndSelectField($this->schema['components'][$this->activePageIndex]['components'], $id);
    }
    
    private function findAndSelectField(array $components, string $id): bool
    {
        foreach ($components as $component) {
            if ($component['id'] === $id) {
                $this->selectedField = $component;
                $this->loadFieldProperties($component);
                $this->showFieldEditor = true;
                return true;
            }
            if (isset($component['components']) && $this->findAndSelectField($component['components'], $id)) {
                return true;
            }
        }
        return false;
    }


    private function loadFieldProperties(array $field): void
    {
        $this->fieldLabel = $field['label'] ?? '';
        $this->fieldKey = $field['key'] ?? '';
        $this->fieldDescription = $field['description'] ?? '';
        $this->fieldText = $field['text'] ?? '';
        $this->fieldRequired = $field['validate']['required'] ?? false;
        $this->fieldValues = $field['values'] ?? [];
        
        // Parse conditional expression into structured fields
        $this->hasCondition = false;
        $this->conditionField = '';
        $this->conditionOperator = '==';
        $this->conditionValue = '';
        
        if (!empty($field['conditional']['hide'])) {
            $expr = $field['conditional']['hide'];
            // Parse: field == 'value' or field != 'value'
            if (preg_match("/(\w+)\s*(==|!=)\s*'([^']+)'/", $expr, $matches)) {
                $this->hasCondition = true;
                $this->conditionField = $matches[1];
                $this->conditionOperator = $matches[2];
                $this->conditionValue = $matches[3];
            }
        }
    }

    public function saveField(): void
    {
        if (!$this->selectedFieldId) return;

        $this->updateComponentInTree($this->schema['components'], $this->selectedFieldId);
        
        session()->flash('fieldMessage', 'Field updated!');
    }
    
    private function updateComponentInTree(array &$components, string $id): bool
    {
        foreach ($components as &$component) {
            if ($component['id'] === $id) {
                // Found it, update properties
                $config = FieldTypes::get($component['type']);
                
                // Update label for fields with labels
                if (($config['keyed'] ?? false) || ($config['hasLabel'] ?? false)) {
                    $component['label'] = $this->fieldLabel;
                }
                
                // Update keyed field properties
                if ($config['keyed'] ?? false) {
                    $component['key'] = $this->fieldKey;
                    $component['description'] = $this->fieldDescription ?: null;
                    
                    // Validation
                    if ($this->fieldRequired) {
                        $component['validate']['required'] = true;
                    } else {
                        unset($component['validate']['required']);
                    }
                    if (empty($component['validate'])) {
                        unset($component['validate']);
                    }
                }
                
                // Text for presentation fields
                if ($config['hasText'] ?? false) {
                    $component['text'] = $this->fieldText;
                }
                
                // Values for selection fields
                if ($config['hasValues'] ?? false) {
                    $component['values'] = array_values(array_filter($this->fieldValues, fn($v) => !empty($v['label'])));
                }
                
                // Conditional (build expression from structured fields)
                if ($this->hasCondition && $this->conditionField && $this->conditionValue !== '') {
                    $expr = "{$this->conditionField} {$this->conditionOperator} '{$this->conditionValue}'";
                    $component['conditional']['hide'] = $expr;
                } else {
                    unset($component['conditional']);
                }
                
                $this->selectedField = $component;
                return true;
            }
            
            // Recurse
            if (isset($component['components'])) {
                if ($this->updateComponentInTree($component['components'], $id)) {
                    return true;
                }
            }
        }
        return false;
    }

    public function editPage(int $index): void
    {
        $page = $this->schema['components'][$index] ?? null;
        if ($page) {
            $this->activePageIndex = $index;
            $this->selectField($page['id']);
        }
    }

    public function deleteField(): void
    {
        if (!$this->selectedFieldId) return;

        $this->schema['components'] = array_values(
            array_filter($this->schema['components'], fn($c) => $c['id'] !== $this->selectedFieldId)
        );

        $this->clearSelection();
    }

    public function clearSelection(): void
    {
        $this->selectedFieldId = null;
        $this->selectedField = [];
        $this->showFieldEditor = false;
    }

    public function moveField(string $id, string $direction): void
    {
        // 1. Find the path to the component
        $path = $this->findComponentPath($this->schema['components'], $id);
        
        if (!$path) return;

        $list = &$path['list'];
        $index = $path['index'];
        $component = $list[$index];

        if ($direction === 'up') {
            if ($index > 0) {
                // Check previous sibling
                $sibling = $list[$index - 1];
                $config = FieldTypes::get($sibling['type']);
                
                // If Sibling is Container (and moving item is NOT a Page), Enters Sibling
                if (($config['isContainer'] ?? false) && $component['type'] !== 'page') {
                   if (!isset($list[$index - 1]['components'])) {
                       $list[$index - 1]['components'] = [];
                   }
                   $list[$index - 1]['components'][] = $component;
                   array_splice($list, $index, 1);
                } else {
                    // Normal Swap
                    $list[$index] = $sibling;
                    $list[$index - 1] = $component;
                }
            } else {
                // At Top of List
                // Try to JUMP to Previous Uncle Container
                if (isset($path['grandParentList']) && isset($path['parentIndex']) && $component['type'] !== 'page') {
                    $grandParentList = &$path['grandParentList'];
                    $parentIndex = $path['parentIndex'];
                    
                    if ($parentIndex > 0) {
                        $uncle = $grandParentList[$parentIndex - 1];
                        $uncleConfig = FieldTypes::get($uncle['type']);
                        
                        // If Uncle is Container, Move From [Parent, Top] to [Uncle, Bottom]
                        if ($uncleConfig['isContainer'] ?? false) {
                            if (!isset($grandParentList[$parentIndex - 1]['components'])) {
                                $grandParentList[$parentIndex - 1]['components'] = [];
                            }
                            // Append to Uncle
                            $grandParentList[$parentIndex - 1]['components'][] = $component;
                            // Remove from Parents List
                            array_splice($list, $index, 1);
                        }
                    }
                }
            }
        } elseif ($direction === 'down') {
            if ($index < count($list) - 1) {
                // Check next sibling
                $sibling = $list[$index + 1];
                $config = FieldTypes::get($sibling['type']);
                
                // If Sibling is Container (and moving item is NOT a Page), Enters Sibling
                if (($config['isContainer'] ?? false) && $component['type'] !== 'page') {
                    if (!isset($list[$index + 1]['components'])) {
                        $list[$index + 1]['components'] = [];
                    }
                    array_unshift($list[$index + 1]['components'], $component);
                    array_splice($list, $index, 1);
                } else {
                    // Normal Swap
                    $list[$index] = $sibling;
                    $list[$index + 1] = $component;
                }
            } else {
               // At Bottom of List
               // Try to JUMP to Next Uncle Container
                if (isset($path['grandParentList']) && isset($path['parentIndex']) && $component['type'] !== 'page') {
                    $grandParentList = &$path['grandParentList'];
                    $parentIndex = $path['parentIndex'];
                    
                    if ($parentIndex < count($grandParentList) - 1) {
                         $uncle = $grandParentList[$parentIndex + 1];
                         $uncleConfig = FieldTypes::get($uncle['type']);
                         
                         // If Uncle is Container, Move From [Parent, Bottom] to [Uncle, Top]
                         if ($uncleConfig['isContainer'] ?? false) {
                            if (!isset($grandParentList[$parentIndex + 1]['components'])) {
                                $grandParentList[$parentIndex + 1]['components'] = [];
                            }
                            // Prepend to Uncle
                            array_unshift($grandParentList[$parentIndex + 1]['components'], $component);
                            // Remove from Parent List
                            array_splice($list, $index, 1);
                         }
                    }
                }
            }
        }
    }

    private function findComponentPath(array &$components, string $id, ?array &$grandParentList = null, ?int $parentIndex = null): ?array
    {
        foreach ($components as $index => &$component) {
            if ($component['id'] === $id) {
                return [
                    'list' => &$components,
                    'index' => $index,
                    'grandParentList' => &$grandParentList,
                    'parentIndex' => $parentIndex
                ];
            }
            
            if (isset($component['components'])) {
                // Recurse
                $result = $this->findComponentPath($component['components'], $id, $components, $index);
                if ($result) return $result;
            }
        }
        return null;
    }

    public function addValue(): void
    {
        $this->fieldValues[] = ['label' => '', 'value' => ''];
    }

    public function removeValue(int $index): void
    {
        unset($this->fieldValues[$index]);
        $this->fieldValues = array_values($this->fieldValues);
    }

    public function duplicateField(): void
    {
        if (!$this->selectedFieldId) return;

        foreach ($this->schema['components'] as $index => $component) {
            if ($component['id'] === $this->selectedFieldId) {
                $newComponent = $component;
                $newComponent['id'] = 'Field_' . uniqid();
                if (isset($newComponent['key'])) {
                    $newComponent['key'] = $newComponent['key'] . '_copy';
                }
                array_splice($this->schema['components'], $index + 1, 0, [$newComponent]);
                $this->selectField($newComponent['id']);
                break;
            }
        }
    }

    /**
     * Get fields available for conditional logic (keyed fields with values)
     */
    public function getAvailableConditionFieldsProperty(): array
    {
        $allFields = $this->getAllFieldsRecursive($this->schema['components'] ?? []);
        
        $fields = [];
        foreach ($allFields as $c) {
            // Only include keyed fields (excluding the current field)
            if (($c['key'] ?? null) && $c['id'] !== $this->selectedFieldId) {
                $fields[] = [
                    'key' => $c['key'],
                    'label' => $c['label'] ?? $c['key'],
                    'values' => $c['values'] ?? [],
                ];
            }
        }
        return $fields;
    }

    /**
     * Get values for the selected condition field
     */
    public function getConditionValuesProperty(): array
    {
        $allFields = $this->getAllFieldsRecursive($this->schema['components'] ?? []);
        
        foreach ($allFields as $c) {
            if (($c['key'] ?? null) === $this->conditionField) {
                return $c['values'] ?? [];
            }
        }
        return [];
    }
    
    private function getAllFieldsRecursive(array $components): array
    {
        $fields = [];
        foreach ($components as $component) {
            $fields[] = $component;
            
            if (!empty($component['components'])) {
                $fields = array_merge($fields, $this->getAllFieldsRecursive($component['components']));
            }
        }
        return $fields;
    }

    public function getAvailableSectionsProperty(): array
    {
        // Recursively find all containers (Groups, Pages)
        // Group them by Page
        $sections = [];
        
        // Determine if selected field is a container
        $isContainer = false;
        if ($this->selectedField && isset($this->selectedField['type'])) {
            $config = FieldTypes::get($this->selectedField['type']);
            $isContainer = $config['isContainer'] ?? false;
        }

        foreach ($this->schema['components'] ?? [] as $pageIndex => $page) {
            $pageLabel = $page['label'] ?? "Page " . ($pageIndex + 1);
            $sections[$pageLabel] = []; // Initialize page group
            
            // Add the page itself as a target ONLY if the moving field is a Container OR Presentation element
            $selectedType = $this->selectedField['type'] ?? '';
            if ($isContainer || in_array($selectedType, ['text', 'separator'])) {
                $sections[$pageLabel][] = [
                    'id' => $page['id'],
                    'label' => "Page Root",
                    'type' => 'page',
                ];
            }
            
            // Find nested containers in this page
            if (!empty($page['components'])) {
                 $nestedContainers = $this->findContainersRecursive($page['components']);
                 foreach ($nestedContainers as $container) {
                     $sections[$pageLabel][] = $container;
                 }
            }
        }
        
        return $sections;
    }
    
    private function findContainersRecursive(array $components, int $depth = 0): array
    {
        $containers = [];
        foreach ($components as $c) {
            $config = FieldTypes::get($c['type']);
            if ($config['isContainer'] ?? false) {
                $containers[] = [
                    'id' => $c['id'],
                    'label' => str_repeat("- ", $depth) . ($c['label'] ?? $c['type']),
                    'type' => $c['type']
                ];
                
                if (!empty($c['components'])) {
                    $containers = array_merge($containers, $this->findContainersRecursive($c['components'], $depth + 1));
                }
            }
        }
        return $containers;
    }

    public function moveFieldToSection(string $targetContainerId): void
    {
        if (!$this->selectedField) return;
        
        $fieldId = $this->selectedField['id'];
        
        // 1. Find component and remove it
        $path = $this->findComponentPath($this->schema['components'], $fieldId);
        if (!$path) return;
        
        $component = $path['list'][$path['index']]; // Copy
        array_splice($path['list'], $path['index'], 1); // Remove
        
        // 2. Find target container and append
        // Special case: Target is a Page (Root)
        // Pages are in schema['components']
        
        // Find path to target container
        // We need a finder that returns the component reference, NOT the list containing it.
        // Actually, findComponentPath gives us the list and index. list[index] is the container.
        
        $targetPath = $this->findComponentPath($this->schema['components'], $targetContainerId);
        
        if ($targetPath) {
            $container = &$targetPath['list'][$targetPath['index']];
            if (!isset($container['components'])) {
                $container['components'] = [];
            }
            $container['components'][] = $component;
            
            // Provide feedback
            session()->flash('fieldMessage', 'Field moved to ' . ($container['label'] ?? 'new section'));
        }
    }
    public function render()
    {
        return view('livewire.form-builder', [
            'forms' => Form::orderBy('updated_at', 'desc')->get(),
            'fieldTypes' => FieldTypes::byGroup(),
            'fieldGroups' => FieldTypes::groups(),
        ]);
    }
}
