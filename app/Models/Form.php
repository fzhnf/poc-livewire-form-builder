<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Form extends Model
{
    protected $fillable = ['name', 'description', 'schema', 'is_active', 'schema_version'];

    protected $casts = [
        'schema' => 'array',
        'is_active' => 'boolean',
    ];

    public function responses(): HasMany
    {
        return $this->hasMany(FormResponse::class);
    }

    /**
     * Get components from schema
     */
    public function getComponentsAttribute(): array
    {
        return $this->schema['components'] ?? [];
    }

    /**
     * Create default empty schema
     */
    public static function defaultSchema(): array
    {
        return [
            'type' => 'default',
            'schemaVersion' => 1,
            'components' => [],
        ];
    }

    /**
     * Add a component to the schema
     */
    public function addComponent(array $component, ?int $index = null): void
    {
        $schema = $this->schema;
        
        // Generate ID if not present
        if (!isset($component['id'])) {
            $component['id'] = 'Field_' . uniqid();
        }
        
        if ($index !== null) {
            array_splice($schema['components'], $index, 0, [$component]);
        } else {
            $schema['components'][] = $component;
        }
        
        $this->schema = $schema;
    }

    /**
     * Update a component in the schema
     */
    public function updateComponent(string $id, array $properties): void
    {
        $schema = $this->schema;
        
        foreach ($schema['components'] as &$component) {
            if ($component['id'] === $id) {
                $component = array_merge($component, $properties);
                break;
            }
        }
        
        $this->schema = $schema;
    }

    /**
     * Remove a component from the schema
     */
    public function removeComponent(string $id): void
    {
        $schema = $this->schema;
        
        $schema['components'] = array_values(
            array_filter($schema['components'], fn($c) => $c['id'] !== $id)
        );
        
        $this->schema = $schema;
    }

    /**
     * Reorder components
     */
    public function reorderComponents(array $orderedIds): void
    {
        $schema = $this->schema;
        $components = collect($schema['components'])->keyBy('id');
        
        $schema['components'] = collect($orderedIds)
            ->map(fn($id) => $components[$id] ?? null)
            ->filter()
            ->values()
            ->toArray();
        
        $this->schema = $schema;
    }
}
