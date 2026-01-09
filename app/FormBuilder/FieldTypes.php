<?php

namespace App\FormBuilder;

/**
 * Field type definitions like form-js
 */
class FieldTypes
{
    public static function all(): array
    {
        return [
            // Basic Input
            'textfield' => [
                'name' => 'Text Field',
                'group' => 'basic-input',
                'icon' => 'lucide-pencil',
                'keyed' => true,
                'emptyValue' => '',
                'hasValidation' => ['required', 'minLength', 'maxLength', 'pattern'],
            ],
            'textarea' => [
                'name' => 'Text Area',
                'group' => 'basic-input',
                'icon' => 'lucide-file-text',
                'keyed' => true,
                'emptyValue' => '',
                'hasValidation' => ['required', 'minLength', 'maxLength'],
            ],
            'number' => [
                'name' => 'Number',
                'group' => 'basic-input',
                'icon' => 'lucide-hash',
                'keyed' => true,
                'emptyValue' => null,
                'hasValidation' => ['required', 'min', 'max'],
            ],
            'email' => [
                'name' => 'Email',
                'group' => 'basic-input',
                'icon' => 'lucide-mail',
                'keyed' => true,
                'emptyValue' => '',
                'hasValidation' => ['required'],
            ],
            'date' => [
                'name' => 'Date',
                'group' => 'basic-input',
                'icon' => 'lucide-calendar',
                'keyed' => true,
                'emptyValue' => null,
                'hasValidation' => ['required'],
            ],
            
            // Selection
            'radio' => [
                'name' => 'Radio Group',
                'group' => 'selection',
                'icon' => 'lucide-circle-dot',
                'keyed' => true,
                'emptyValue' => null,
                'hasValues' => true,
                'hasValidation' => ['required'],
            ],
            'checkbox' => [
                'name' => 'Checkbox',
                'group' => 'selection',
                'icon' => 'lucide-check-square',
                'keyed' => true,
                'emptyValue' => false,
                'hasValidation' => ['required'],
            ],
            'checklist' => [
                'name' => 'Checklist',
                'group' => 'selection',
                'icon' => 'lucide-list-checks',
                'keyed' => true,
                'emptyValue' => [],
                'hasValues' => true,
                'hasValidation' => ['required'],
            ],
            'select' => [
                'name' => 'Dropdown',
                'group' => 'selection',
                'icon' => 'lucide-chevron-down',
                'keyed' => true,
                'emptyValue' => null,
                'hasValues' => true,
                'hasValidation' => ['required'],
            ],
            
            // Presentation
            'text' => [
                'name' => 'Static Text',
                'group' => 'presentation',
                'icon' => 'lucide-type',
                'keyed' => false,
                'hasText' => true,
            ],
            'separator' => [
                'name' => 'Separator',
                'group' => 'presentation',
                'icon' => 'lucide-minus',
                'keyed' => false,
            ],
            
            // Containers
            'group' => [
                'name' => 'Group',
                'group' => 'container',
                'icon' => 'lucide-box-select',
                'keyed' => false,
                'isContainer' => true,
                'hasLabel' => true,
            ],
            'dynamiclist' => [
                'name' => 'Dynamic List',
                'group' => 'container',
                'icon' => 'lucide-repeat',
                'keyed' => true,
                'isContainer' => true,
                'isRepeatable' => true,
                'emptyValue' => [],
                'hasLabel' => true,
            ],
            // Logical container
            'page' => [
                'name' => 'Page',
                'group' => 'container',
                'icon' => 'lucide-sticky-note',
                'isContainer' => true,
                'hasLabel' => true,
                'keyed' => false,
            ],
        ];
    }

    public static function get(string $type): ?array
    {
        return self::all()[$type] ?? null;
    }

    public static function groups(): array
    {
        return [
            'basic-input' => 'Input',
            'selection' => 'Selection',
            'presentation' => 'Presentation',
            'container' => 'Containers',
        ];
    }

    public static function byGroup(): array
    {
        $grouped = [];
        foreach (self::all() as $type => $config) {
            $group = $config['group'];
            $grouped[$group][$type] = $config;
        }
        return $grouped;
    }

    /**
     * Create default component for a type
     */
    public static function createComponent(string $type, array $overrides = []): array
    {
        $config = self::get($type);
        if (!$config) {
            throw new \InvalidArgumentException("Unknown field type: {$type}");
        }

        $component = [
            'id' => 'Field_' . uniqid(),
            'type' => $type,
        ];

        // Add key for keyed fields
        if ($config['keyed'] ?? false) {
            $component['key'] = 'field_' . substr(uniqid(), -6);
        }
        
        // Add label for fields with labels
        if (($config['keyed'] ?? false) || ($config['hasLabel'] ?? false)) {
            $component['label'] = $config['name'];
        }

        // Add text for presentation fields
        if ($config['hasText'] ?? false) {
            $component['text'] = 'Enter text here...';
        }

        // Add values for selection fields
        if ($config['hasValues'] ?? false) {
            $component['values'] = [
                ['label' => 'Option 1', 'value' => 'option1'],
                ['label' => 'Option 2', 'value' => 'option2'],
            ];
        }
        
        // Add components array for containers
        if ($config['isContainer'] ?? false) {
            $component['components'] = [];
        }
        
        // Default repetitions for dynamic list
        if ($config['isRepeatable'] ?? false) {
            $component['defaultRepetitions'] = 1;
        }

        return array_merge($component, $overrides);
    }
}
