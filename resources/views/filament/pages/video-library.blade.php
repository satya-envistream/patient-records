<x-filament-panels::page>
    <div class="space-y-6">
        @php $videos = $this->getVideos(); @endphp

        @if(count($videos) === 0)
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-12 text-center">
                <x-heroicon-o-video-camera class="w-12 h-12 mx-auto text-gray-400" />
                <h3 class="mt-4 text-lg font-medium text-gray-900 dark:text-white">No Videos Yet</h3>
                <p class="mt-2 text-sm text-gray-500">Upload videos through medical records to see them here.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($videos as $video)
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                        <div class="aspect-video bg-gray-900 relative">
                            <video
                                class="w-full h-full object-contain"
                                controls
                                preload="metadata"
                                controlsList="nodownload"
                            >
                                <source src="{{ $video['file_url'] }}" type="video/{{ $video['file_type'] === 'mov' ? 'quicktime' : $video['file_type'] }}">
                                Your browser does not support the video tag.
                            </video>
                        </div>
                        <div class="p-4">
                            <h3 class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ $video['file_name'] }}</h3>
                            <div class="flex items-center justify-between mt-2">
                                <p class="text-xs text-gray-500">{{ $video['patient_name'] }}</p>
                                <p class="text-xs text-gray-400">{{ $video['date'] }}</p>
                            </div>
                            @if($video['description'])
                                <p class="mt-2 text-xs text-gray-600 dark:text-gray-400">{{ $video['description'] }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-filament-panels::page>
