<div class="flex h-[calc(100vh-57px)]">
    {{-- Left Sidebar: Palette --}}
    <aside class="w-64 bg-dark-card border-r border-dark-border overflow-y-auto p-4">
        <div class="mb-4">
            <h3 class="text-xs uppercase text-slate-700 font-semibold mb-2">Forms</h3>
            <select wire:change="loadForm($event.target.value)" class="w-full p-2 bg-dark-input border border-dark-border rounded text-sm">
                <option value="">Select a form...</option>
                @foreach($forms as $f)
                    <option value="{{ $f->id }}" {{ $formId == $f->id ? 'selected' : '' }}>{{ $f->name }}</option>
                @endforeach
            </select>
            <button wire:click="createForm" class="w-full mt-2 px-3 py-2 bg-blue-600 text-white hover:bg-blue-700 rounded text-sm font-medium transition">
                + New Form
            </button>
        </div>

        @if($form)
            <div class="border-t border-dark-border pt-4">
                <h3 class="text-xs uppercase text-slate-700 font-semibold mb-3">Add Section</h3>
                <p class="text-xs text-slate-700 mb-3">Add a section to organize your form fields</p>

                {{-- Only show containers at root level --}}
                <div class="grid grid-cols-1 gap-2">
                    @foreach(['group', 'dynamiclist'] as $type)
                        @php $config = \App\FormBuilder\FieldTypes::get($type); @endphp
                        <button
                            wire:click="addField('{{ $type }}')"
                            class="p-3 bg-dark-input hover:bg-dark-hover border border-dark-border rounded flex items-center gap-3 transition text-sm"
                            title="{{ $config['name'] }}"
                        >
                            <x-dynamic-component :component="$config['icon']" class="w-6 h-6 text-slate-600 group-hover:text-blue-400 transition" />
                            <div class="text-left">
                                <div class="font-medium">{{ $config['name'] }}</div>
                                <div class="text-xs text-slate-700">{{ $type === 'group' ? 'Static section' : 'Repeatable items' }}</div>
                            </div>
                        </button>
                    @endforeach
                </div>

                {{-- Presentation elements (can be at root) --}}
                <h3 class="text-xs uppercase text-slate-700 font-semibold mt-4 mb-2">Presentation</h3>
                <div class="grid grid-cols-2 gap-2">
                    @foreach(['text', 'separator'] as $type)
                        @php $config = \App\FormBuilder\FieldTypes::get($type); @endphp
                        <button
                            wire:click="addField('{{ $type }}')"
                            class="p-2 bg-dark-input hover:bg-dark-hover border border-dark-border rounded text-center transition text-sm"
                            title="{{ $config['name'] }}"
                        >
                            <x-dynamic-component :component="$config['icon']" class="w-6 h-6 mx-auto mb-1 text-slate-600 group-hover:text-blue-400 transition" />
                            <div class="text-xs text-slate-600 truncate">{{ $config['name'] }}</div>
                        </button>
                    @endforeach
                </div>
            </div>
        @endif
    </aside>

    {{-- Main: Canvas --}}
    <main class="flex-1 overflow-y-auto p-6 bg-dark-bg">

        {{-- Error Flash Message --}}
        @if(session()->has('error'))
            <div class="mb-4 p-4 bg-red-500/10 border border-red-500/50 text-red-400 rounded-lg flex items-center gap-3 animate-pulse">
                <x-lucide-alert-triangle class="w-6 h-6 text-red-400" />
                <div>{{ session('error') }}</div>
            </div>
        @endif
        @if(session('message'))
            <div class="mb-4 p-3 bg-green-500/20 border border-green-500/30 rounded text-green-400 text-sm">
                {{ session('message') }}
            </div>
        @endif

        @if($form)
            {{-- Form Header --}}
            <div class="bg-dark-card rounded-lg p-4 border border-dark-border mb-4">
                <div class="flex items-center justify-between gap-4 mb-4">
                    <div class="flex-1">
                        <input type="text" wire:model="formName" placeholder="Form name"
                            class="w-full text-xl font-semibold bg-transparent border-none focus:outline-none mb-1">
                        <textarea wire:model="formDescription" placeholder="Description (optional)" rows="1"
                            class="w-full p-2 bg-dark-input border border-dark-border rounded text-sm resize-none"></textarea>
                    </div>
                    <div class="flex flex-col items-end gap-2">
                         <div class="flex items-center gap-2">
                            <button wire:click="saveForm" class="px-4 py-2 bg-blue-600 text-white hover:bg-blue-700 rounded text-sm font-medium transition flex items-center gap-2">
                                <x-lucide-save class="w-4 h-4" /> Save
                            </button>
                            <a href="{{ route('form.view', $form->id) }}" target="_blank"
                                class="px-4 py-2 bg-dark-input hover:bg-dark-hover border border-dark-border rounded text-sm transition flex items-center gap-2">
                                <x-lucide-eye class="w-4 h-4" /> Preview
                            </a>
                        </div>
                        <label class="flex items-center gap-2 cursor-pointer text-sm text-slate-600">
                            <input type="checkbox" wire:model="formIsActive" class="w-4 h-4 accent-blue-500">
                            Active
                        </label>
                    </div>
                </div>

                {{-- Stepper Navigation --}}
                <div class="flex items-center gap-2 overflow-x-auto pb-2 border-t border-dark-border pt-4">
                    @foreach($schema['components'] ?? [] as $index => $page)
                        @if(($page['type'] ?? '') === 'page')
                            <div class="relative group">
                                <button
                                    wire:click="selectPage({{ $index }})"
                                    class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm transition whitespace-nowrap
                                        {{ $activePageIndex === $index
                                            ? 'bg-blue-600 text-white text-white shadow-md shadow-blue-900/50'
                                            : 'bg-dark-input text-slate-600 hover:bg-dark-hover' }}"
                                >
                                    <span class="w-5 h-5 flex items-center justify-center rounded-full text-xs font-bold
                                        {{ $activePageIndex === $index ? 'bg-white/20' : 'bg-slate-200 text-slate-700' }}">
                                        {{ $index + 1 }}
                                    </span>
                                    <span>{{ $page['label'] ?? 'Page ' . ($index + 1) }}</span>
                                </button>

                                {{-- Page Actions --}}
                                @if(count($schema['components']) > 1)
                                    <button
                                        wire:click="deletePage({{ $index }})"
                                        wire:confirm="Delete Page {{ $index + 1 }}?"
                                        class="absolute -top-2 -right-2 w-5 h-5 bg-red-500 hover:bg-red-600 rounded-full text-white text-xs opacity-0 group-hover:opacity-100 transition shadow flex items-center justify-center z-20"
                                        title="Delete Page"
                                    ><x-lucide-x class="w-3 h-3" /></button>
                                @endif

                                <button
                                    wire:click.stop="editPage({{ $index }})"
                                    class="absolute -bottom-2 -right-2 w-5 h-5 bg-slate-600 hover:bg-blue-600 text-white rounded-full text-white text-[10px] opacity-0 group-hover:opacity-100 transition shadow flex items-center justify-center z-20"
                                    title="Edit Page Properties"
                                ><x-lucide-pencil class="w-3 h-3" /></button>
                            </div>

                            @if(!$loop->last)
                                <div class="w-4 h-0.5 bg-dark-border"></div>
                            @endif
                        @endif
                    @endforeach

                    <button wire:click="addPage" class="flex-shrink-0 w-8 h-8 flex items-center justify-center rounded-full bg-dark-input hover:bg-dark-hover border border-dark-border text-slate-600 ml-2" title="Add Page">
                        <x-lucide-plus class="w-5 h-5" />
                    </button>
                </div>
            </div>

            {{-- Components List (Active Page) --}}
            <div class="space-y-3">
                @php $activePage = $this->activePage; @endphp

                @if(empty($activePage['components']))
                    <div class="py-12 text-center text-slate-700 border-2 border-dashed border-dark-border rounded-lg">
                        <x-lucide-sticky-note class="w-12 h-12 mb-3 text-slate-600 mx-auto" />
                        <p>This page is empty</p>
                        <p class="text-xs">Add a section from the left sidebar</p>
                    </div>
                @else
                    @forelse($activePage['components'] ?? [] as $index => $component)
                        @php $config = \App\FormBuilder\FieldTypes::get($component['type']); @endphp
                        <div
                            wire:key="field-{{ $component['id'] }}"
                            wire:click="selectField('{{ $component['id'] }}')"
                            class="bg-dark-card rounded-lg p-4 border-2 cursor-pointer transition group
                                {{ $selectedFieldId === $component['id'] ? 'border-blue-500' : 'border-dark-border hover:border-slate-500' }}"
                        >
                            <div class="flex justify-between items-start mb-2">
                                <div class="flex items-center gap-2 text-sm text-slate-600">
                                    <x-dynamic-component :component="$config['icon'] ?? 'lucide-box'" class="w-4 h-4 text-slate-700" />
                                <span class="uppercase text-xs font-semibold">{{ $component['type'] }}</span>
                            </div>
                            <div class="flex gap-1 opacity-0 group-hover:opacity-100 transition">
                                @if($index > 0)
                                    <button wire:click.stop="moveField('{{ $component['id'] }}', 'up')" class="p-1 text-slate-600 hover:text-blue-600"><x-lucide-arrow-up class="w-4 h-4" /></button>
                                @endif
                                @if($index < count($schema['components']) - 1)
                                    <button wire:click.stop="moveField('{{ $component['id'] }}', 'down')" class="p-1 text-slate-600 hover:text-blue-600"><x-lucide-arrow-down class="w-4 h-4" /></button>
                                @endif
                            </div>
                        </div>

                        @if($component['type'] === 'text')
                            <div class="prose prose prose-sm max-w-none markdown-content">
                                {!! \Illuminate\Support\Str::markdown($component['text'] ?? '') !!}
                            </div>
                        @elseif($component['type'] === 'separator')
                            <hr class="border-dark-border">
                        @elseif($component['type'] === 'group' || $component['type'] === 'dynamiclist')
                            <div class="font-medium mb-2 flex items-center gap-2">
                                @if($component['type'] === 'dynamiclist')<x-lucide-repeat class="w-4 h-4 text-blue-400"/> @endif
                                {{ $component['label'] ?? ($component['type'] === 'group' ? 'Group' : 'Dynamic List') }}
                                @if($component['validate']['required'] ?? false)
                                    <span class="text-red-400">*</span>
                                @endif
                            </div>
                            @if(!empty($component['key']))
                                <div class="text-xs text-slate-700 font-mono mb-2">key: {{ $component['key'] }}</div>
                            @endif
                            <div class="border-l-2 {{ $component['type'] === 'group' ? 'border-purple-500/30' : 'border-blue-500/30' }} pl-3 py-2 bg-slate-50 rounded space-y-2">
                                {{-- Nested fields --}}
                                @foreach($component['components'] ?? [] as $nestedIndex => $nested)
                                    @php $nestedConfig = \App\FormBuilder\FieldTypes::get($nested['type']); @endphp
                                    <div
                                        wire:key="nested-{{ $nested['id'] }}"
                                        wire:click.stop="selectField('{{ $nested['id'] }}')"
                                        class="flex items-center justify-between p-2 rounded border transition cursor-pointer group
                                            {{ $selectedFieldId === $nested['id']
                                                ? 'bg-blue-600/20 border-blue-500'
                                                : 'bg-dark-card/50 border-dark-border/50 hover:border-slate-500' }}"
                                    >
                                        <span class="flex items-center gap-2">
                                            <x-dynamic-component :component="$nestedConfig['icon'] ?? 'lucide-box'" class="w-4 h-4 text-slate-700" />
                                            <span>{{ $nested['label'] ?? $nested['type'] }}</span>
                                            @if(!empty($nested['key']))
                                                <span class="text-xs text-slate-700 font-mono">({{ $nested['key'] }})</span>
                                            @endif
                                        </span>

                                        <div class="flex items-center gap-1">
                                            <div class="flex gap-1 opacity-0 group-hover:opacity-100 transition mr-2">
                                                <button wire:click.stop="moveField('{{ $nested['id'] }}', 'up')" class="p-1 text-slate-600 hover:text-blue-600" title="Move Up"><x-lucide-arrow-up class="w-4 h-4" /></button>
                                                <button wire:click.stop="moveField('{{ $nested['id'] }}', 'down')" class="p-1 text-slate-600 hover:text-blue-600" title="Move Down"><x-lucide-arrow-down class="w-4 h-4" /></button>
                                            </div>

                                            <button
                                                wire:click.stop="removeFromContainer('{{ $component['id'] }}', '{{ $nested['id'] }}')"
                                                class="text-red-400 hover:text-red-300 text-xs px-2 py-1 rounded hover:bg-red-500/10 transition"
                                                title="Remove"
                                            >&times;</button>
                                        </div>
                                    </div>
                                @endforeach

                                {{-- Add field dropdown --}}
                                <div class="relative" x-data="{ open: false }">
                                    <button
                                        type="button"
                                        @click.stop="open = !open"
                                        class="w-full py-2 border border-dashed border-slate-300 rounded text-xs text-slate-600 hover:border-slate-500 hover:text-slate-800 transition"
                                    >
                                        + Add Field Inside
                                    </button>
                                    <div
                                        x-show="open"
                                        @click.away="open = false"
                                        x-cloak
                                        class="absolute left-0 right-0 top-full mt-1 bg-dark-card border border-dark-border rounded shadow-lg z-10 p-2 grid grid-cols-2 gap-1"
                                    >
                                        @foreach(['textfield', 'textarea', 'number', 'email', 'select', 'radio', 'checkbox', 'checklist'] as $fieldType)
                                            @php $ft = \App\FormBuilder\FieldTypes::get($fieldType); @endphp
                                            <button
                                                type="button"
                                                wire:click="addField('{{ $fieldType }}', '{{ $component['id'] }}')"
                                                @click="open = false"
                                                class="p-1 text-xs text-left hover:bg-dark-hover rounded flex items-center gap-1"
                                            >
                                                <x-dynamic-component :component="$ft['icon']" class="w-4 h-4 text-slate-600" />
                                                <span>{{ $ft['name'] }}</span>
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="font-medium">
                                {{ $component['label'] ?? 'Untitled' }}
                                @if($component['validate']['required'] ?? false)
                                    <span class="text-red-400">*</span>
                                @endif
                            </div>
                            @if(!empty($component['description']))
                                <div class="text-sm text-slate-600">{{ $component['description'] }}</div>
                            @endif
                            @if(!empty($component['key']))
                                <div class="text-xs text-slate-700 mt-1 font-mono">key: {{ $component['key'] }}</div>
                            @endif
                            @if(!empty($component['conditional']))
                                <div class="text-xs text-purple-400 mt-1">🔀 Conditional: {{ $component['conditional']['hide'] }}</div>
                            @endif
                        @endif
                    </div>
                @empty
                    <div class="text-center py-16 border-2 border-dashed border-dark-border rounded-lg text-slate-700">
                        <x-lucide-clipboard-list class="w-12 h-12 mb-2 text-slate-600 mx-auto" />
                        <div>Add fields from the left panel</div>
                    </div>
                @endforelse
                @endif
            </div>
        @else
            <div class="text-center py-20 text-slate-700">
                <x-lucide-file-edit class="w-20 h-20 mb-4 text-slate-700 mx-auto" />
                <div class="text-xl">Select or create a form to start building</div>
            </div>
        @endif
    </main>

    {{-- Right Sidebar: Properties Panel --}}
    @if($showFieldEditor && $selectedField)
        <aside class="w-80 bg-dark-card border-l border-dark-border overflow-y-auto p-4">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-semibold">Field Properties</h3>
                <button wire:click="clearSelection" class="text-slate-600 hover:text-blue-600 text-xl">&times;</button>
            </div>

            @if(session('fieldMessage'))
                <div class="mb-3 p-2 bg-green-500/20 border border-green-500/30 rounded text-green-400 text-xs">
                    {{ session('fieldMessage') }}
                </div>
            @endif

            @php $config = \App\FormBuilder\FieldTypes::get($selectedField['type']); @endphp

            <div class="space-y-4">
                {{-- Type indicator --}}
                <div class="p-3 bg-dark-input rounded flex items-center gap-2">
                    <x-dynamic-component :component="$config['icon'] ?? 'lucide-box'" class="w-5 h-5 text-slate-800" />
                    <span class="font-medium">{{ $config['name'] ?? $selectedField['type'] }}</span>
                </div>

                {{-- Label for keyed or hasLabel fields --}}
                @if(($config['keyed'] ?? false) || ($config['hasLabel'] ?? false))
                    <div>
                        <label class="block text-xs text-slate-600 mb-1">Label</label>
                        <input type="text" wire:model="fieldLabel" class="w-full p-2 bg-dark-input border border-dark-border rounded text-sm">
                    </div>
                @endif

                {{-- Keyed field specific properties --}}
                @if($config['keyed'] ?? false)
                    <div>
                        <label class="block text-xs text-slate-600 mb-1">Key</label>
                        <input type="text" wire:model="fieldKey" class="w-full p-2 bg-dark-input border border-dark-border rounded text-sm font-mono">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-600 mb-1">Description</label>
                        <input type="text" wire:model="fieldDescription" class="w-full p-2 bg-dark-input border border-dark-border rounded text-sm">
                    </div>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" wire:model="fieldRequired" class="w-4 h-4 accent-blue-500">
                        <span class="text-sm">Required</span>
                    </label>
                @endif

                {{-- Container info --}}
                @if($config['isContainer'] ?? false)
                    <div class="p-2 bg-purple-500/10 border border-purple-500/20 rounded text-xs text-purple-400">
                        📦 Container field - nested fields will be added inside this component
                    </div>
                @endif

                {{-- Text field for presentation --}}
                @if($config['hasText'] ?? false)
                    <div>
                        <label class="block text-xs text-slate-600 mb-1">Content (Markdown)</label>
                        <textarea wire:model="fieldText" rows="6" class="w-full p-2 bg-dark-input border border-dark-border rounded text-sm font-mono"></textarea>
                    </div>
                @endif

                {{-- Values for selection fields --}}
                @if($config['hasValues'] ?? false)
                    <div>
                        <label class="block text-xs text-slate-600 mb-2">Options</label>
                        <div class="space-y-2">
                            @foreach($fieldValues as $i => $val)
                                <div class="flex gap-2">
                                    <input type="text" wire:model="fieldValues.{{ $i }}.label" placeholder="Label"
                                        class="flex-1 p-2 bg-dark-input border border-dark-border rounded text-sm">
                                    <input type="text" wire:model="fieldValues.{{ $i }}.value" placeholder="Value"
                                        class="w-24 p-2 bg-dark-input border border-dark-border rounded text-sm font-mono">
                                    <button wire:click="removeValue({{ $i }})" class="px-2 text-red-400 hover:text-red-300">&times;</button>
                                </div>
                            @endforeach
                        </div>
                        <button wire:click="addValue" class="mt-2 px-3 py-1 bg-dark-input hover:bg-dark-hover border border-dark-border rounded text-xs">
                            + Add Option
                        </button>
                    </div>
                @endif

                {{-- Conditional Logic (Visual Builder) --}}
                @if($config['keyed'] ?? false)
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <label class="text-xs text-slate-600">Conditional Visibility</label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" wire:model.live="hasCondition" class="w-4 h-4 accent-purple-500">
                                <span class="text-xs text-slate-800">Hide when...</span>
                            </label>
                        </div>

                        @if($hasCondition)
                            <div class="p-3 bg-purple-500/10 border border-purple-500/20 rounded space-y-3">
                                <div class="text-xs text-purple-300 font-medium mb-2">🔀 Hide this field when:</div>

                                {{-- Field selector --}}
                                <div>
                                    <label class="block text-xs text-slate-600 mb-1">Field</label>
                                    <select wire:model.live="conditionField" class="w-full p-2 bg-dark-input border border-dark-border rounded text-sm">
                                        <option value="">Select a field...</option>
                                        @foreach($this->availableConditionFields as $f)
                                            <option value="{{ $f['key'] }}">{{ $f['label'] }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Operator selector --}}
                                <div>
                                    <label class="block text-xs text-slate-600 mb-1">Condition</label>
                                    <select wire:model="conditionOperator" class="w-full p-2 bg-dark-input border border-dark-border rounded text-sm">
                                        <option value="==">equals</option>
                                        <option value="!=">does not equal</option>
                                    </select>
                                </div>

                                {{-- Value selector/input --}}
                                <div>
                                    <label class="block text-xs text-slate-600 mb-1">Value</label>
                                    @if(!empty($this->conditionValues))
                                        <select wire:model="conditionValue" class="w-full p-2 bg-dark-input border border-dark-border rounded text-sm">
                                            <option value="">Select a value...</option>
                                            @foreach($this->conditionValues as $v)
                                                <option value="{{ $v['value'] }}">{{ $v['label'] }}</option>
                                            @endforeach
                                        </select>
                                    @else
                                        <input type="text" wire:model="conditionValue" placeholder="Enter value"
                                            class="w-full p-2 bg-dark-input border border-dark-border rounded text-sm">
                                    @endif
                                </div>

                                {{-- Preview --}}
                                @if($conditionField && $conditionValue !== '')
                                    <div class="text-xs text-slate-600 p-2 bg-dark-card rounded font-mono">
                                        {{ $conditionField }} {{ $conditionOperator }} '{{ $conditionValue }}'
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                @endif

                {{-- Move to Section --}}
                @if(($selectedField['type'] ?? '') !== 'page')
                    <div class="pt-4 border-t border-dark-border">
                        <label class="block text-xs text-slate-600 mb-1">Move to Section</label>
                        <select
                            wire:change="moveFieldToSection($event.target.value)"
                            class="w-full p-2 bg-dark-input border border-dark-border rounded text-sm"
                        >
                            <option value="">Select destination...</option>
                            @foreach($this->availableSections as $pageLabel => $sections)
                                <optgroup label="{{ $pageLabel }}">
                                    @foreach($sections as $sec)
                                        {{-- Don't allow moving into itself if it's a container --}}
                                        @if($sec['id'] !== $selectedField['id'])
                                            <option value="{{ $sec['id'] }}">
                                                {{ $sec['label'] }}
                                            </option>
                                        @endif
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </div>
                @endif

                {{-- Actions --}}
                <div class="flex gap-2 pt-4">
                    <button wire:click="saveField" class="flex-1 px-4 py-2 bg-blue-600 text-white hover:bg-blue-700 rounded text-sm font-medium transition">
                        Apply
                    </button>
                    <button wire:click="duplicateField" class="px-4 py-2 bg-dark-input hover:bg-dark-hover border border-dark-border rounded text-sm transition" title="Duplicate">
                        <x-lucide-copy class="w-4 h-4" />
                    </button>
                    <button
                        wire:click="deleteField"
                        wire:confirm="Delete this field?"
                        class="px-4 py-2 bg-red-500/20 text-red-400 hover:bg-red-500/30 border border-red-500/30 rounded text-sm transition"
                        title="Delete"
                    >
                        <x-lucide-trash-2 class="w-4 h-4" />
                    </button>
                </div>
            </div>
        </aside>
    @endif
</div>
