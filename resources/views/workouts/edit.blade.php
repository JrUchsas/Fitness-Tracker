<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('dashboard') }}" class="w-9 h-9 bg-[#19191b] hover:bg-[#232325] border border-white/[0.08] text-[#a1a1a6] hover:text-[#ededed] rounded-lg inline-flex items-center justify-center transition-colors duration-150" title="Back to dashboard">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <path d="m12 19-7-7 7-7" />
                        <path d="M19 12H5" />
                    </svg>
                </a>
                <h1 class="text-[22px] sm:text-[26px] font-medium text-[#ededed] tracking-[-0.02em] leading-tight">
                    {{ __('Edit Workout Session') }}
                </h1>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-[#19191b] rounded-2xl border border-white/[0.08] p-6 sm:p-8" x-data="workoutEditForm('{{ old('type', $workout->type) }}', {{ old('duration_minutes', $workout->duration_minutes) }}, '{{ old('distance_km', $workout->distance_km) }}', '{{ old('speed_kmh', $workout->speed_kmh) }}', '{{ old('calories_burned', $workout->calories_burned) }}')">

                <form action="{{ route('workouts.update', $workout) }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PUT')

                    {{-- Exercise Type --}}
                    <div>
                        <label for="type" class="block text-[13px] font-medium text-[#a1a1a6] mb-1.5">Exercise type</label>
                        <select id="type" name="type" x-model="type" @change="onTypeChange()" class="block w-full rounded-lg border border-white/[0.08] bg-[#0f0f10] text-[#ededed] focus:outline-none focus:border-[#f59e0b]/60 focus:ring-1 focus:ring-[#f59e0b]/60 text-[14px] py-2.5 px-3 transition-colors duration-150" required>
                            <option value="Indoor Cycling">Indoor Cycling</option>
                            <option value="Treadmill">Treadmill</option>
                            <option value="Heavyweight Training">Heavyweight Training</option>
                            <option value="Jump Rope">Jump Rope</option>
                            <option value="Yoga">Yoga</option>
                            <option value="Other">Other</option>
                        </select>
                        <x-input-error :messages="$errors->get('type')" class="mt-1.5" />
                    </div>

                    {{-- Duration & Date --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="duration_minutes" class="block text-[13px] font-medium text-[#a1a1a6] mb-1.5">Duration (min)</label>
                            <input id="duration_minutes" type="number" name="duration_minutes" x-model="duration" min="1" max="1440" placeholder="30" required class="block w-full rounded-lg border border-white/[0.08] bg-[#0f0f10] text-[#ededed] placeholder-[#85858b] focus:outline-none focus:border-[#f59e0b]/60 focus:ring-1 focus:ring-[#f59e0b]/60 text-[14px] py-2.5 px-3 tabular-nums transition-colors duration-150" />
                            <x-input-error :messages="$errors->get('duration_minutes')" class="mt-1.5" />
                        </div>

                        <div>
                            <label for="workout_date" class="block text-[13px] font-medium text-[#a1a1a6] mb-1.5">Date &amp; time</label>
                            <div class="relative flex items-center">
                                <input id="workout_date" type="text" name="workout_date" value="{{ old('workout_date', $workout->workout_date->setTimezone('Asia/Dhaka')->format('d/m/Y H:i')) }}" required class="block w-full rounded-lg border border-white/[0.08] bg-[#0f0f10] text-[#ededed] focus:outline-none focus:border-[#f59e0b]/60 focus:ring-1 focus:ring-[#f59e0b]/60 text-[14px] py-2.5 pl-3 pr-9 transition-colors duration-150 cursor-pointer tabular-nums" />
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-[#85858b]">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                        <rect x="3" y="4" width="18" height="18" rx="2" />
                                        <line x1="16" y1="2" x2="16" y2="6" />
                                        <line x1="8" y1="2" x2="8" y2="6" />
                                        <line x1="3" y1="10" x2="21" y2="10" />
                                    </svg>
                                </div>
                            </div>
                            <x-input-error :messages="$errors->get('workout_date')" class="mt-1.5" />
                        </div>
                    </div>

                    {{-- Conditional Cardio Fields --}}
                    <template x-if="isCardio">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="distance_km" class="block text-[13px] font-medium text-[#a1a1a6] mb-1.5">Distance (km)</label>
                                <input id="distance_km" type="number" step="0.01" min="0" max="999.99" name="distance_km" x-model="distance" placeholder="12.5" class="block w-full rounded-lg border border-white/[0.08] bg-[#0f0f10] text-[#ededed] placeholder-[#85858b] focus:outline-none focus:border-[#f59e0b]/60 focus:ring-1 focus:ring-[#f59e0b]/60 text-[14px] py-2.5 px-3 tabular-nums transition-colors duration-150" />
                                <x-input-error :messages="$errors->get('distance_km')" class="mt-1.5" />
                            </div>

                            <div>
                                <label for="speed_kmh" class="block text-[13px] font-medium text-[#a1a1a6] mb-1.5">Speed (km/h)</label>
                                <input id="speed_kmh" type="number" step="0.1" min="0" max="200" name="speed_kmh" x-model="speed" placeholder="25.0" class="block w-full rounded-lg border border-white/[0.08] bg-[#0f0f10] text-[#ededed] placeholder-[#85858b] focus:outline-none focus:border-[#f59e0b]/60 focus:ring-1 focus:ring-[#f59e0b]/60 text-[14px] py-2.5 px-3 tabular-nums transition-colors duration-150" />
                                <x-input-error :messages="$errors->get('speed_kmh')" class="mt-1.5" />
                            </div>
                        </div>
                    </template>

                    {{-- Conditional Heavyweight Training Fields --}}
                    <template x-if="type === 'Heavyweight Training'">
                        <div class="space-y-4">
                            <div>
                                <label for="weight_kg" class="block text-[13px] font-medium text-[#a1a1a6] mb-1.5">Load (kg)</label>
                                <input id="weight_kg" type="number" step="0.5" min="0" max="1000" name="weight_kg" value="{{ old('weight_kg', $workout->weight_kg) }}" placeholder="80.0" class="block w-full rounded-lg border border-white/[0.08] bg-[#0f0f10] text-[#ededed] placeholder-[#85858b] focus:outline-none focus:border-[#f59e0b]/60 focus:ring-1 focus:ring-[#f59e0b]/60 text-[14px] py-2.5 px-3 tabular-nums transition-colors duration-150" />
                                <x-input-error :messages="$errors->get('weight_kg')" class="mt-1.5" />
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="sets" class="block text-[13px] font-medium text-[#a1a1a6] mb-1.5">Sets</label>
                                    <input id="sets" type="number" min="1" max="500" name="sets" value="{{ old('sets', $workout->sets) }}" placeholder="4" class="block w-full rounded-lg border border-white/[0.08] bg-[#0f0f10] text-[#ededed] placeholder-[#85858b] focus:outline-none focus:border-[#f59e0b]/60 focus:ring-1 focus:ring-[#f59e0b]/60 text-[14px] py-2.5 px-3 tabular-nums transition-colors duration-150" />
                                    <x-input-error :messages="$errors->get('sets')" class="mt-1.5" />
                                </div>

                                <div>
                                    <label for="reps" class="block text-[13px] font-medium text-[#a1a1a6] mb-1.5">Reps per set</label>
                                    <input id="reps" type="number" min="1" max="5000" name="reps" value="{{ old('reps', $workout->reps) }}" placeholder="12" class="block w-full rounded-lg border border-white/[0.08] bg-[#0f0f10] text-[#ededed] placeholder-[#85858b] focus:outline-none focus:border-[#f59e0b]/60 focus:ring-1 focus:ring-[#f59e0b]/60 text-[14px] py-2.5 px-3 tabular-nums transition-colors duration-150" />
                                    <x-input-error :messages="$errors->get('reps')" class="mt-1.5" />
                                </div>
                            </div>
                        </div>
                    </template>

                    {{-- Conditional Jump Rope Fields --}}
                    <template x-if="type === 'Jump Rope'">
                        <div>
                            <label for="jumps_count" class="block text-[13px] font-medium text-[#a1a1a6] mb-1.5">Total jumps</label>
                            <input id="jumps_count" type="number" min="1" max="50000" name="jumps_count" value="{{ old('jumps_count', $workout->jumps_count) }}" placeholder="1200" class="block w-full rounded-lg border border-white/[0.08] bg-[#0f0f10] text-[#ededed] placeholder-[#85858b] focus:outline-none focus:border-[#f59e0b]/60 focus:ring-1 focus:ring-[#f59e0b]/60 text-[14px] py-2.5 px-3 tabular-nums transition-colors duration-150" />
                            <x-input-error :messages="$errors->get('jumps_count')" class="mt-1.5" />
                        </div>
                    </template>

                    {{-- Calories Input --}}
                    <div>
                        <label for="calories_burned" class="block text-[13px] font-medium text-[#a1a1a6] mb-1.5">Calories (kcal)</label>
                        <input id="calories_burned" type="number" min="0" max="20000" name="calories_burned" value="{{ old('calories_burned', $workout->calories_burned) }}" placeholder="100" class="block w-full rounded-lg border border-white/[0.08] bg-[#0f0f10] text-[#ededed] placeholder-[#85858b] focus:outline-none focus:border-[#f59e0b]/60 focus:ring-1 focus:ring-[#f59e0b]/60 text-[14px] py-2.5 px-3 tabular-nums transition-colors duration-150" />
                        <x-input-error :messages="$errors->get('calories_burned')" class="mt-1.5" />
                    </div>

                    {{-- Notes --}}
                    <div>
                        <label for="notes" class="block text-[13px] font-medium text-[#a1a1a6] mb-1.5">Notes (optional)</label>
                        <textarea id="notes" name="notes" rows="4" placeholder="Heart rate, splits, perceived effort" class="block w-full rounded-lg border border-white/[0.08] bg-[#0f0f10] text-[#ededed] placeholder-[#85858b] focus:outline-none focus:border-[#f59e0b]/60 focus:ring-1 focus:ring-[#f59e0b]/60 text-[14px] py-2.5 px-3 transition-colors duration-150">{{ old('notes', $workout->notes) }}</textarea>
                        <x-input-error :messages="$errors->get('notes')" class="mt-1.5" />
                    </div>

                    <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-2 pt-4 border-t border-white/[0.08]">
                        <a href="{{ route('dashboard') }}" class="h-10 px-4 inline-flex items-center justify-center bg-[#232325] hover:bg-[#2c2c30] border border-white/[0.08] text-[#ededed] font-medium text-[14px] rounded-lg transition-colors duration-150">
                            Cancel
                        </a>
                        <button type="submit" class="h-10 px-5 bg-[#ededed] hover:bg-white text-[#141415] font-medium text-[14px] rounded-lg shadow-[inset_0_1px_0_rgba(255,255,255,0.2)] active:scale-[0.98] transition-[background-color,transform] duration-150 cursor-pointer">
                            Update workout session
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    {{-- Interactive Form Alpine Component Script --}}
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('workoutEditForm', (initialType, initialDuration, initialDistance, initialSpeed, initialCalories) => ({
                type: initialType || 'Indoor Cycling',
                duration: initialDuration || 30,
                distance: initialDistance || '',
                speed: initialSpeed || '',
                calories: initialCalories || '',

                get isCardio() {
                    return ['Indoor Cycling', 'Treadmill'].includes(this.type);
                },

                onTypeChange() {
                    if (!this.isCardio) {
                        this.distance = '';
                        this.speed = '';
                    }
                }
            }));
        });

        document.addEventListener('DOMContentLoaded', () => {
            if (typeof flatpickr !== 'undefined') {
                flatpickr('#workout_date', {
                    enableTime: true,
                    dateFormat: 'd/m/Y H:i',
                    altInput: true,
                    altFormat: 'd/m/Y h:i K',
                    time_24hr: false,
                    closeOnSelect: true,
                    onChange: function(selectedDates, dateStr, instance) {
                        instance.close();
                    }
                });
            }
        });
    </script>
</x-app-layout>
