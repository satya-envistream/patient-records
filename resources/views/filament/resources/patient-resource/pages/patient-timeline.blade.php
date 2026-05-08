<x-filament-panels::page>
    <div class="space-y-6">
        {{-- Patient Info Card --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-full bg-primary-100 dark:bg-primary-900 flex items-center justify-center">
                    <x-heroicon-o-user class="w-8 h-8 text-primary-600 dark:text-primary-400" />
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white">{{ $this->record->name }}</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        {{ $this->record->patient_id }} &bull;
                        {{ $this->record->age ? $this->record->age . ' years' : '' }}
                        {{ $this->record->gender ? '• ' . ucfirst($this->record->gender) : '' }}
                        {{ $this->record->blood_group ? '• ' . $this->record->blood_group : '' }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Timeline --}}
        @php $timelineData = $this->getTimelineData(); @endphp

        @if(count($timelineData) === 0)
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-12 text-center">
                <x-heroicon-o-clock class="w-12 h-12 mx-auto text-gray-400" />
                <h3 class="mt-4 text-lg font-medium text-gray-900 dark:text-white">No Medical Records Yet</h3>
                <p class="mt-2 text-sm text-gray-500">Medical records will appear here as a timeline once added.</p>
            </div>
        @else
            <div class="relative">
                {{-- Timeline line --}}
                <div class="absolute left-8 top-0 bottom-0 w-0.5 bg-gray-200 dark:bg-gray-700"></div>

                @foreach($timelineData as $entry)
                    <div class="relative pl-20 pb-8">
                        {{-- Timeline dot --}}
                        <div class="absolute left-6 w-4 h-4 rounded-full bg-primary-500 border-4 border-white dark:border-gray-900 shadow"></div>

                        {{-- Date badge --}}
                        <div class="mb-3">
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-medium bg-primary-100 text-primary-800 dark:bg-primary-900 dark:text-primary-200">
                                <x-heroicon-m-calendar class="w-3 h-3" />
                                {{ $entry['visit_date'] }}
                            </span>
                        </div>

                        {{-- Content card --}}
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                            @if($entry['diagnosis'])
                                <div class="mb-3">
                                    <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300">Diagnosis</h4>
                                    <p class="text-gray-900 dark:text-white">{{ $entry['diagnosis'] }}</p>
                                </div>
                            @endif

                            @if($entry['prescription'])
                                <div class="mb-3">
                                    <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300">Prescription</h4>
                                    <p class="text-gray-600 dark:text-gray-400 whitespace-pre-line">{{ $entry['prescription'] }}</p>
                                </div>
                            @endif

                            @if($entry['doctor_remarks'])
                                <div class="mb-3">
                                    <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300">Doctor Remarks</h4>
                                    <p class="text-gray-600 dark:text-gray-400 whitespace-pre-line">{{ $entry['doctor_remarks'] }}</p>
                                </div>
                            @endif

                            @if($entry['notes'])
                                <div class="mb-3">
                                    <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300">Notes</h4>
                                    <p class="text-gray-600 dark:text-gray-400 whitespace-pre-line">{{ $entry['notes'] }}</p>
                                </div>
                            @endif

                            {{-- Media Files --}}
                            @if(count($entry['media_files']) > 0)
                                <div class="mt-4 border-t border-gray-100 dark:border-gray-700 pt-4">
                                    <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">Attachments</h4>
                                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                                        @foreach($entry['media_files'] as $file)
                                            @if($file['category'] === 'image')
                                                <div class="relative group rounded-lg overflow-hidden border border-gray-200 dark:border-gray-600">
                                                    <img src="{{ $file['file_url'] }}" alt="{{ $file['file_name'] }}" class="w-full h-32 object-cover" loading="lazy" />
                                                    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition-all flex items-center justify-center">
                                                        <a href="{{ $file['file_url'] }}" target="_blank" class="opacity-0 group-hover:opacity-100 text-white">
                                                            <x-heroicon-o-magnifying-glass-plus class="w-6 h-6" />
                                                        </a>
                                                    </div>
                                                    <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/60 to-transparent p-2">
                                                        <p class="text-xs text-white truncate">{{ $file['file_name'] }}</p>
                                                    </div>
                                                </div>
                                            @elseif($file['category'] === 'video')
                                                <div class="relative rounded-lg overflow-hidden border border-gray-200 dark:border-gray-600">
                                                    <div class="w-full h-32 bg-gray-900 flex items-center justify-center">
                                                        <a href="{{ $file['file_url'] }}" target="_blank" class="text-white hover:text-primary-400 transition">
                                                            <x-heroicon-o-play-circle class="w-12 h-12" />
                                                        </a>
                                                    </div>
                                                    <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/60 to-transparent p-2">
                                                        <p class="text-xs text-white truncate">{{ $file['file_name'] }}</p>
                                                    </div>
                                                </div>
                                            @else
                                                <a href="{{ $file['file_url'] }}" target="_blank" class="flex items-center gap-2 p-3 rounded-lg border border-gray-200 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                                    <x-heroicon-o-document class="w-8 h-8 text-red-500" />
                                                    <div class="min-w-0">
                                                        <p class="text-xs font-medium text-gray-900 dark:text-white truncate">{{ $file['file_name'] }}</p>
                                                        <p class="text-xs text-gray-500 uppercase">{{ $file['file_type'] }}</p>
                                                    </div>
                                                </a>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-filament-panels::page>
