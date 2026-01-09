# form-js Style Livewire Form Builder

A Laravel + Livewire implementation of a dynamic form builder inspired by [@bpmn-io/form-js](https://github.com/bpmn-io/form-js).

## Key Features

- **JSON Schema Storage** - Forms stored as JSON like form-js
- **Dynamic Field Rendering** - Fields rendered from schema at runtime
- **Multiple Field Types** - Text, textarea, number, email, date, radio, checkbox, select, checklist
- **Conditional Logic** - Hide fields based on other field values
- **Properties Panel** - Edit field properties inline
- **Validation** - Built-in validation support

## Quick Start

```bash
cd poc/livewire-form-builder

# Install dependencies
composer install

# Run migrations
php artisan migrate:fresh --seed

# Start server
php artisan serve
```

Visit **http://localhost:8000**

## Schema Format

Forms use a JSON schema similar to form-js:

```json
{
  "type": "default",
  "schemaVersion": 1,
  "components": [
    {
      "id": "Field_1",
      "type": "textfield",
      "key": "firstName",
      "label": "First Name",
      "validate": { "required": true }
    },
    {
      "id": "Field_2",
      "type": "radio",
      "key": "status",
      "label": "Status",
      "values": [
        { "label": "Active", "value": "active" },
        { "label": "Inactive", "value": "inactive" }
      ]
    },
    {
      "id": "Field_3",
      "type": "textfield",
      "key": "details",
      "label": "Details",
      "conditional": {
        "hide": "status != 'active'"
      }
    }
  ]
}
```

## Available Field Types

| Type | Description | Has Values |
|------|-------------|------------|
| `textfield` | Single-line text | No |
| `textarea` | Multi-line text | No |
| `number` | Numeric input | No |
| `email` | Email input | No |
| `date` | Date picker | No |
| `select` | Dropdown | Yes |
| `radio` | Radio buttons | Yes |
| `checkbox` | Single checkbox | No |
| `checklist` | Multiple checkboxes | Yes |
| `text` | Static markdown text | No |
| `separator` | Horizontal line | No |
| `group` | Visual grouping container | No |
| `dynamiclist` | Repeatable field set | No |

## Conditional Logic

Hide fields based on expressions:

```json
{
  "conditional": {
    "hide": "status != 'employed'"
  }
}
```

Supported operators: `==`, `!=`, `&&`, `||`

## Project Structure

```
app/
├── FormBuilder/
│   └── FieldTypes.php      # Field type definitions
├── Livewire/
│   ├── FormBuilder.php     # Editor component
│   ├── FormViewer.php      # Viewer component
│   └── FormList.php        # List component
└── Models/
    ├── Form.php            # Form model (stores schema as JSON)
    └── FormResponse.php    # Response model (stores data as JSON)

resources/views/livewire/
├── form-builder.blade.php  # Editor UI
├── form-viewer.blade.php   # Form renderer
└── form-list.blade.php     # Forms list

database/
├── migrations/
│   └── 2026_01_09_000001_create_survey_tables.php
└── seeders/
    └── SampleFormSeeder.php
```

## Comparison with Previous PoC

| Feature | Old PoC | This PoC |
|---------|---------|----------|
| Schema | Normalized DB tables | JSON in DB |
| Field Types | Separate table | Config class |
| Extensibility | Add DB rows | Add to config |
| Migrations | Complex | Simple |
| Portability | Export/import required | Copy JSON |
| Conditional | Not implemented | Expression-based |

## API

### Form Model

```php
// Create form
$form = Form::create([
    'name' => 'My Form',
    'schema' => Form::defaultSchema(),
]);

// Add component
$form->addComponent([
    'type' => 'textfield',
    'key' => 'name',
    'label' => 'Name',
]);
$form->save();

// Access components
foreach ($form->components as $component) {
    echo $component['type'];
}
```

### FieldTypes

```php
use App\FormBuilder\FieldTypes;

// Get all types
$types = FieldTypes::all();

// Create default component
$component = FieldTypes::createComponent('textfield');

// Get types by group
$grouped = FieldTypes::byGroup();
```

## Routes

| Route | Component | Description |
|-------|-----------|-------------|
| `/` | FormList | List all forms |
| `/builder?formId=X` | FormBuilder | Edit form schema |
| `/form/{id}` | FormViewer | Fill out form |
