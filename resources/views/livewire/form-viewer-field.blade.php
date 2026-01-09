@props(['component'])

@php 
    $config = \App\FormBuilder\FieldTypes::get($component['type']); 
    $key = $component['key'] ?? null;
    // We assume the parent has checked for visibility, or we check here?
    // Proper way: passed down component should be rendered. 
    // Field visibility check is done by parent for flow control, 
    // but we can check here to be safe if passed directly.
@endphp

<div class="space-y-1">
    @switch($component['type'])
        @case('text')
            <div class="prose prose prose-sm max-w-none markdown-content">
                {!! \Illuminate\Support\Str::markdown($component['text'] ?? '') !!}
            </div>
            @break

        @case('separator')
            <hr class="border-dark-border my-6">
            @break

        @case('textfield')
            <label class="block font-medium">
                {{ $component['label'] }}
                @if($component['validate']['required'] ?? false)<span class="text-red-400">*</span>@endif
            </label>
            @if($component['description'] ?? null)
                <p class="text-sm text-slate-600">{{ $component['description'] }}</p>
            @endif
            <input 
                type="text" 
                wire:model="data.{{ $key }}"
                class="w-full p-3 bg-dark-input border border-dark-border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
            >
            @if(isset($errors[$key]))
                <p class="text-sm text-red-400">{{ $errors[$key][0] }}</p>
            @endif
            @break

        @case('email')
            <label class="block font-medium">
                {{ $component['label'] }}
                @if($component['validate']['required'] ?? false)<span class="text-red-400">*</span>@endif
            </label>
            @if($component['description'] ?? null)
                <p class="text-sm text-slate-600">{{ $component['description'] }}</p>
            @endif
            <input 
                type="email" 
                wire:model="data.{{ $key }}"
                class="w-full p-3 bg-dark-input border border-dark-border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
            >
            @if(isset($errors[$key]))
                <p class="text-sm text-red-400">{{ $errors[$key][0] }}</p>
            @endif
            @break

        @case('number')
            <label class="block font-medium">
                {{ $component['label'] }}
                @if($component['validate']['required'] ?? false)<span class="text-red-400">*</span>@endif
            </label>
            @if($component['description'] ?? null)
                <p class="text-sm text-slate-600">{{ $component['description'] }}</p>
            @endif
            <input 
                type="number" 
                wire:model="data.{{ $key }}"
                class="w-full p-3 bg-dark-input border border-dark-border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
            >
            @if(isset($errors[$key]))
                <p class="text-sm text-red-400">{{ $errors[$key][0] }}</p>
            @endif
            @break

        @case('date')
            <label class="block font-medium">
                {{ $component['label'] }}
                @if($component['validate']['required'] ?? false)<span class="text-red-400">*</span>@endif
            </label>
            @if($component['description'] ?? null)
                <p class="text-sm text-slate-600">{{ $component['description'] }}</p>
            @endif
            <input 
                type="date" 
                wire:model="data.{{ $key }}"
                class="w-full p-3 bg-dark-input border border-dark-border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
            >
            @if(isset($errors[$key]))
                <p class="text-sm text-red-400">{{ $errors[$key][0] }}</p>
            @endif
            @break

        @case('textarea')
            <label class="block font-medium">
                {{ $component['label'] }}
                @if($component['validate']['required'] ?? false)<span class="text-red-400">*</span>@endif
            </label>
            @if($component['description'] ?? null)
                <p class="text-sm text-slate-600">{{ $component['description'] }}</p>
            @endif
            <textarea 
                wire:model="data.{{ $key }}"
                rows="4"
                class="w-full p-3 bg-dark-input border border-dark-border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
            ></textarea>
            @if(isset($errors[$key]))
                <p class="text-sm text-red-400">{{ $errors[$key][0] }}</p>
            @endif
            @break

        @case('select')
            <label class="block font-medium">
                {{ $component['label'] }}
                @if($component['validate']['required'] ?? false)<span class="text-red-400">*</span>@endif
            </label>
            @if($component['description'] ?? null)
                <p class="text-sm text-slate-600">{{ $component['description'] }}</p>
            @endif
            <select 
                wire:model.live="data.{{ $key }}"
                class="w-full p-3 bg-dark-input border border-dark-border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
            >
                <option value="">Select an option...</option>
                @foreach($component['values'] ?? [] as $option)
                    <option value="{{ $option['value'] }}">{{ $option['label'] }}</option>
                @endforeach
            </select>
            @if(isset($errors[$key]))
                <p class="text-sm text-red-400">{{ $errors[$key][0] }}</p>
            @endif
            @break
            
        @case('radio')
            <label class="block font-medium mb-2">
                {{ $component['label'] }}
                @if($component['validate']['required'] ?? false)<span class="text-red-400">*</span>@endif
            </label>
            @if($component['description'] ?? null)
                <p class="text-sm text-slate-600 mb-3">{{ $component['description'] }}</p>
            @endif
            <div class="space-y-2">
                @foreach($component['values'] ?? [] as $option)
                    <label class="flex items-center gap-3 p-3 bg-dark-input border border-dark-border rounded-lg cursor-pointer hover:border-slate-500 transition">
                        <input 
                            type="radio" 
                            wire:model.live="data.{{ $key }}"
                            value="{{ $option['value'] }}"
                            class="w-4 h-4 text-blue-600 bg-slate-200 text-slate-700 border-slate-500 focus:ring-blue-500"
                        >
                        <span>{{ $option['label'] }}</span>
                    </label>
                @endforeach
            </div>
            @if(isset($errors[$key]))
                <p class="text-sm text-red-400">{{ $errors[$key][0] }}</p>
            @endif
            @break

        @case('checklist')
            <label class="block font-medium mb-2">
                {{ $component['label'] }}
                @if($component['validate']['required'] ?? false)<span class="text-red-400">*</span>@endif
            </label>
            @if($component['description'] ?? null)
                <p class="text-sm text-slate-600 mb-3">{{ $component['description'] }}</p>
            @endif
            <div class="space-y-2">
                @foreach($component['values'] ?? [] as $option)
                    <label class="flex items-center gap-3 p-3 bg-dark-input border border-dark-border rounded-lg cursor-pointer hover:border-slate-500 transition">
                        <input 
                            type="checkbox" 
                            wire:model="data.{{ $key }}"
                            value="{{ $option['value'] }}"
                            class="w-4 h-4 text-blue-600 bg-slate-200 text-slate-700 border-slate-500 rounded focus:ring-blue-500"
                        >
                        <span>{{ $option['label'] }}</span>
                    </label>
                @endforeach
            </div>
            @if(isset($errors[$key]))
                <p class="text-sm text-red-400">{{ $errors[$key][0] }}</p>
            @endif
            @break

        @case('checkbox')
            <label class="flex items-start gap-3 p-3 bg-dark-input border border-dark-border rounded-lg cursor-pointer hover:border-slate-500 transition">
                <input 
                    type="checkbox" 
                    wire:model="data.{{ $key }}"
                    class="mt-1 w-4 h-4 text-blue-600 bg-slate-200 text-slate-700 border-slate-500 rounded focus:ring-blue-500"
                >
                <div>
                    <span class="font-medium">{{ $component['label'] }}</span>
                    @if($component['description'] ?? null)
                        <p class="text-sm text-slate-600 mt-1">{{ $component['description'] }}</p>
                    @endif
                </div>
            </label>
            @if(isset($errors[$key]))
                <p class="text-sm text-red-400">{{ $errors[$key][0] }}</p>
            @endif
            @break
            
        @case('group')
            <fieldset class="border border-dark-border rounded-lg p-4 bg-slate-50">
                @if($component['label'] ?? false)
                    <legend class="px-2 text-sm font-semibold text-blue-400">{{ $component['label'] }}</legend>
                @endif
                
                <div class="space-y-4">
                    @foreach($component['components'] ?? [] as $nc)
                        @if(!$this->isFieldHidden($nc))
                            @include('livewire.form-viewer-field', ['component' => $nc])
                        @endif
                    @endforeach
                </div>
            </fieldset>
            @break
            
        @case('dynamiclist')
            <div class="border border-dark-border rounded-lg p-4 bg-slate-50">
                @if($component['label'] ?? false)
                    <h3 class="text-sm font-semibold text-blue-400 mb-3">{{ $component['label'] }}</h3>
                @endif
                
                <div class="space-y-4">
                    @php 
                        $items = $this->data[$key] ?? []; 
                    @endphp
                    
                    @foreach($items as $index => $item)
                        <div class="relative pl-4 border-l-2 border-slate-300">
                            <div class="space-y-4">
                                @foreach($component['components'] ?? [] as $nc)
                                    @if(!$this->isFieldHidden($nc))
                                        {{-- 
                                          CRITICAL: For dynamic list nested items, we must modify the key binding 
                                          so wire:model targets data.listKey.index.fieldKey 
                                          We clone the component to avoid modifying the schema reference.
                                        --}}
                                        @php 
                                            $clonedNc = $nc;
                                            $clonedNc['key'] = "{$key}.{$index}.{$nc['key']}";
                                        @endphp
                                        @include('livewire.form-viewer-field', ['component' => $clonedNc])
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                    
                    <button type="button" wire:click="addDynamicListItem('{{ $key }}')" 
                    <button type="button" wire:click="addDynamicListItem('{{ $key }}')" 
                        class="text-xs flex items-center gap-1 text-blue-400 hover:text-blue-300 transition">
                        <x-lucide-plus-circle class="w-4 h-4" /> <span>Add Item</span>
                    </button>
                </div>
            </div>
            @break
    @endswitch
</div>
