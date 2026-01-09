<div class="max-w-5xl mx-auto py-8 px-4">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Forms</h1>
        <a href="{{ route('builder') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 rounded-lg text-sm font-medium transition text-white flex items-center gap-2">
            <x-lucide-plus class="w-4 h-4" /> New Form
        </a>
    </div>

    <div class="grid gap-4">
        @forelse($forms as $form)
            <div class="bg-dark-card rounded-lg border border-dark-border p-4 hover:border-slate-500 transition">
                <div class="flex justify-between items-start">
                    <div class="flex-1">
                        <div class="flex items-center gap-3">
                            <h2 class="text-lg font-semibold">{{ $form->name }}</h2>
                            @if($form->is_active)
                                <span class="px-2 py-0.5 bg-green-100 text-green-700 text-xs rounded-full border border-green-200">Active</span>
                            @else
                                <span class="px-2 py-0.5 bg-slate-100 text-slate-600 text-xs rounded-full border border-slate-200">Draft</span>
                            @endif
                        </div>
                        @if($form->description)
                            <p class="text-slate-600 text-sm mt-1">{{ Str::limit($form->description, 100) }}</p>
                        @endif
                        <div class="flex items-center gap-4 mt-2 text-xs text-slate-600">
                            <span class="flex items-center gap-1"><x-lucide-layers class="w-3 h-3" /> {{ count($form->components) }} fields</span>
                            <span class="flex items-center gap-1"><x-lucide-users class="w-3 h-3" /> {{ $form->responses_count }} responses</span>
                            <span class="flex items-center gap-1"><x-lucide-clock class="w-3 h-3" /> {{ $form->updated_at->diffForHumans() }}</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('form.view', $form->id) }}" 
                            class="px-3 py-2 bg-slate-100 hover:bg-slate-200 border border-slate-300 rounded text-slate-600 text-sm transition"
                            title="Preview">
                            <x-lucide-eye class="w-4 h-4" />
                        </a>
                        <a href="{{ route('builder', ['formId' => $form->id]) }}" 
                            class="px-3 py-2 bg-slate-100 hover:bg-slate-200 border border-slate-300 rounded text-slate-600 text-sm transition"
                            title="Edit">
                            <x-lucide-pencil class="w-4 h-4" />
                        </a>
                        <button 
                            wire:click="deleteForm({{ $form->id }})"
                            wire:confirm="Are you sure you want to delete this form and all its responses?"
                            class="px-3 py-2 bg-red-100 text-red-600 hover:bg-red-200 border border-red-200 rounded text-sm transition"
                            title="Delete">
                            <x-lucide-trash-2 class="w-4 h-4" />
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-16 bg-white border border-slate-200 rounded-lg shadow-sm">
                <x-lucide-clipboard-list class="w-16 h-16 mx-auto mb-3 text-slate-400" />
                <h3 class="text-lg font-medium mb-2 text-slate-800">No forms yet</h3>
                <p class="text-slate-500 mb-4">Create your first form to get started</p>
                <a href="{{ route('builder') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 rounded-lg text-sm font-medium transition inline-block text-white">
                    Create Form
                </a>
            </div>
        @endforelse
    </div>
</div>
