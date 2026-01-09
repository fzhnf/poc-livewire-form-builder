<div class="max-w-3xl mx-auto py-8 px-4">
    @if($submitted)
        <div class="bg-dark-card rounded-lg p-8 border border-green-500/30 text-center">
            <x-lucide-check-circle class="w-16 h-16 text-green-500 mx-auto mb-4" />
            <h2 class="text-2xl font-bold mb-2">Thank You!</h2>
            <p class="text-slate-600 mb-4">Your response has been submitted successfully.</p>
            <a href="{{ route('forms') }}" class="px-4 py-2 bg-blue-600 text-white hover:bg-blue-700 rounded text-sm font-medium transition inline-block">
                Back to Forms
            </a>
        </div>
    @else
        <div class="bg-dark-card rounded-lg border border-dark-border overflow-hidden">
            {{-- Form Header --}}
            <div class="p-6 border-b border-dark-border">
                <h1 class="text-2xl font-bold">{{ $form->name }}</h1>
                @if($form->description)
                    <p class="text-slate-600 mt-2">{{ $form->description }}</p>
                @endif
            </div>

            {{-- Form Fields --}}
            {{-- Wizard Progress --}}
            <div class="bg-dark-card border-b border-dark-border px-6 py-4">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-medium text-slate-800">
                        Step {{ $this->currentPageIndex + 1 }} of {{ $this->totalPages }}
                    </span>
                    <span class="text-xs text-slate-700">
                        {{ round((($this->currentPageIndex + 1) / $this->totalPages) * 100) }}% Completed
                    </span>
                </div>
                <div class="w-full bg-dark-bg h-2 rounded-full overflow-hidden">
                    <div 
                        class="bg-blue-600 text-white h-full transition-all duration-300 ease-out"
                        style="width: {{ (($this->currentPageIndex + 1) / $this->totalPages) * 100 }}%"
                    ></div>
                </div>
            </div>

            {{-- Form Header --}}
            <div class="p-6 border-b border-dark-border">
                <h1 class="text-2xl font-bold">{{ $form->name }}</h1>
                @if($this->currentPage['label'] ?? null)
                    <h2 class="text-lg text-blue-400 font-medium mt-1">{{ $this->currentPage['label'] }}</h2>
                @endif
                @if($form->description && $this->currentPageIndex === 0)
                    <p class="text-slate-600 mt-2">{{ $form->description }}</p>
                @endif
            </div>

            {{-- Form Fields (Current Page) --}}
            <form wire:submit.prevent="submit" class="p-6 space-y-6">
                
                @if($errors)
                    <div class="p-3 bg-red-500/20 border border-red-500/30 rounded text-red-400 text-sm mb-4">
                        Please check the errors below.
                    </div>
                @endif

                @if(!empty($this->currentPage['components']))
                    @foreach($this->currentPage['components'] as $component)
                         @if(!$this->isFieldHidden($component))
                            @include('livewire.form-viewer-field', ['component' => $component])
                         @endif
                    @endforeach
                @else
                    <p class="text-slate-700 italic text-center py-4">This page is empty.</p>
                @endif
                
                {{-- Wizard Navigation --}}
                <div class="flex items-center justify-between pt-6 border-t border-dark-border mt-8">
                    @if($this->currentPageIndex > 0)
                        <button type="button" wire:click="previousStep" 
                            class="px-6 py-2 bg-dark-input hover:bg-dark-hover border border-dark-border rounded-lg text-sm transition flex items-center gap-2">
                            <x-lucide-arrow-left class="w-4 h-4" /> Back
                        </button>
                    @else
                        <div></div> {{-- Spacer --}}
                    @endif
                    
                    @if($this->currentPageIndex < $this->totalPages - 1)
                        <button type="button" wire:click="nextStep"
                            class="px-6 py-2 bg-blue-600 text-white hover:bg-blue-700 rounded-lg text-sm font-medium transition flex items-center gap-2">
                            Next Step <x-lucide-arrow-right class="w-4 h-4" />
                        </button>
                    @else
                        <button type="submit" 
                            class="px-8 py-2 bg-green-600 text-white hover:bg-green-700 rounded-lg text-sm font-medium transition shadow-lg shadow-green-900/20">
                            Submit Form
                        </button>
                    @endif
                </div>
            </form>
        </div>
    @endif
</div>
