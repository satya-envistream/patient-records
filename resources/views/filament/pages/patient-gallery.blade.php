<x-filament-panels::page>
    <div class="space-y-6">
        @php $images = $this->getImages(); @endphp

        @if(count($images) === 0)
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-12 text-center">
                <x-heroicon-o-photo class="w-12 h-12 mx-auto text-gray-400" />
                <h3 class="mt-4 text-lg font-medium text-gray-900 dark:text-white">No Images Yet</h3>
                <p class="mt-2 text-sm text-gray-500">Upload images through medical records to see them here.</p>
            </div>
        @else
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
                @foreach($images as $image)
                    <div class="group relative rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm hover:shadow-md transition-shadow">
                        <div class="aspect-square">
                            <img src="{{ $image['file_url'] }}" alt="{{ $image['file_name'] }}" class="w-full h-full object-cover" loading="lazy" />
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity">
                            <div class="absolute bottom-0 left-0 right-0 p-3">
                                <p class="text-white text-sm font-medium truncate">{{ $image['patient_name'] }}</p>
                                <p class="text-gray-300 text-xs">{{ $image['date'] }}</p>
                            </div>
                            <div class="absolute top-2 right-2">
                                <a href="{{ $image['file_url'] }}" target="_blank" class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-white/20 backdrop-blur text-white hover:bg-white/40 transition">
                                    <x-heroicon-m-arrow-top-right-on-square class="w-4 h-4" />
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-filament-panels::page>
