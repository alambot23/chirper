<x-layouts.app>
    <x-slot:title>Home | Chirper</x-slot:title>

    <div class="max-w-6xl mx-auto py-12 px-4">

        <div class="flex flex-col md:flex-row items-start gap-10">

            <div class="w-full md:w-1/3 md:sticky md:top-8">
                <x-card />
            </div>

            <div class="w-full md:w-2/3 space-y-6">
                <h3 class="text-[#cba6f7] font-bold text-xl px-2 mb-4 italic">Latest Chirps</h3>

                @foreach ($chirps as $chirp)
                    <div
                        class="bg-[#1e1e2e] border border-[#313244] p-6 rounded-2xl shadow-lg transition hover:border-[#45475a] hover:shadow-2xl">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center space-x-3">

                                <div
                                    class="w-10 h-10 rounded-full bg-[#313244] flex items-center justify-center text-[#cba6f7] font-bold border border-[#45475a]">
                                    {{ substr($chirp['author'], 0, 1) }}
                                </div>
                                <div class="flex flex-col">
                                    <span class="font-bold text-[#cba6f7]">{{ $chirp['author'] }}</span>
                                    <span class="text-[10px] text-[#6c7086] uppercase tracking-widest">User</span>
                                </div>
                            </div>
                            <span class="text-xs text-[#6c7086] italic">{{ $chirp['time'] }}</span>
                        </div>
                        <p class="text-[#a6adc8] leading-relaxed">
                            {{ $chirp['message'] }}
                        </p>
                    </div>
                @endforeach
            </div>

        </div>
    </div>
</x-layouts.app>
