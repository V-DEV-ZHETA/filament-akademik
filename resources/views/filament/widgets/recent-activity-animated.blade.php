<div class="animate-fade-in p-4 bg-white rounded shadow">
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($stats as $index => $stat)
            <div class="p-4 bg-gray-100 rounded shadow hover:shadow-lg transition-all duration-300 transform hover:scale-105 animate-card-{{ $index % 4 }}"
                 style="animation-delay: {{ $index * 0.2 }}s">
                <div class="flex items-center justify-between">
                    <div class="text-sm font-semibold text-gray-700">{{ $stat->label }}</div>
                    <div class="text-2xl font-bold text-gray-900 animate-number-{{ $index % 4 }}">{{ $stat->value }}</div>
                </div>
                <div class="mt-2">
                    <x-heroicon-o-{{ $stat->icon }} class="w-6 h-6 text-gray-500 animate-icon-{{ $index % 4 }}" />
                </div>
                @if(method_exists($stat, 'getProgress') && $stat->getProgress() > 0)
                <div class="mt-3">
                    <div class="w-full bg-gray-200 rounded-full h-2.5 overflow-hidden">
                        <div class="progress-bar progress-bar-{{ $index % 4 }} h-2.5 rounded-full"
                             style="width: 0%; background: linear-gradient(90deg, {{ $stat->getColor() ?? '#3b82f6' }}, {{ $stat->getColor() ?? '#3b82f6' }}aa); --progress-width: {{ $stat->getProgress() }}%;">
                        </div>
                    </div>
                </div>
                @endif
            </div>
        @endforeach
    </div>
</div>

<style>
@keyframes fade-in {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes card-slide-up {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes card-bounce-in {
    0% { opacity: 0; transform: scale(0.3); }
    50% { opacity: 1; transform: scale(1.05); }
    70% { transform: scale(0.9); }
    100% { opacity: 1; transform: scale(1); }
}

@keyframes card-rotate-in {
    from { opacity: 0; transform: rotate(-10deg) scale(0.8); }
    to { opacity: 1; transform: rotate(0deg) scale(1); }
}

@keyframes card-zoom-in {
    from { opacity: 0; transform: scale(0.5); }
    to { opacity: 1; transform: scale(1); }
}

@keyframes icon-bounce {
    0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
    40% { transform: translateY(-8px); }
    60% { transform: translateY(-4px); }
}

@keyframes icon-spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

@keyframes icon-pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.2); }
}

@keyframes icon-wiggle {
    0%, 100% { transform: rotate(0deg); }
    25% { transform: rotate(-5deg); }
    75% { transform: rotate(5deg); }
}

@keyframes number-count {
    from { transform: scale(0.8); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
}

@keyframes progress-fill-smooth {
    from { width: 0%; }
    to { width: var(--progress-width); }
}

@keyframes progress-fill-wave {
    0% { width: 0%; }
    50% { width: calc(var(--progress-width) * 1.2); }
    100% { width: var(--progress-width); }
}

@keyframes progress-fill-bounce {
    0% { width: 0%; }
    60% { width: calc(var(--progress-width) * 0.8); }
    80% { width: calc(var(--progress-width) * 1.1); }
    100% { width: var(--progress-width); }
}

@keyframes progress-fill-elastic {
    0% { width: 0%; }
    55% { width: calc(var(--progress-width) * 1.3); }
    65% { width: calc(var(--progress-width) * 0.9); }
    75% { width: calc(var(--progress-width) * 1.1); }
    100% { width: var(--progress-width); }
}

.animate-fade-in {
    animation: fade-in 0.8s ease-out forwards;
    opacity: 0;
}

.animate-card-0 {
    animation: card-slide-up 0.8s ease-out forwards;
    opacity: 0;
}

.animate-card-1 {
    animation: card-bounce-in 1s ease-out forwards;
    opacity: 0;
}

.animate-card-2 {
    animation: card-rotate-in 0.9s ease-out forwards;
    opacity: 0;
}

.animate-card-3 {
    animation: card-zoom-in 0.7s ease-out forwards;
    opacity: 0;
}

.animate-icon-0 {
    animation: icon-bounce 1.5s ease-in-out 0.5s forwards;
}

.animate-icon-1 {
    animation: icon-spin 2s linear 0.7s forwards;
}

.animate-icon-2 {
    animation: icon-pulse 1s ease-in-out 0.9s forwards;
}

.animate-icon-3 {
    animation: icon-wiggle 1.2s ease-in-out 1.1s forwards;
}

.animate-number-0 {
    animation: number-count 0.6s ease-out 0.8s forwards;
}

.animate-number-1 {
    animation: number-count 0.6s ease-out 1s forwards;
}

.animate-number-2 {
    animation: number-count 0.6s ease-out 1.2s forwards;
}

.animate-number-3 {
    animation: number-count 0.6s ease-out 1.4s forwards;
}

.progress-bar-0 {
    animation: progress-fill-smooth 2s ease-out 1.5s forwards;
}

.progress-bar-1 {
    animation: progress-fill-wave 2.5s ease-in-out 1.7s forwards;
}

.progress-bar-2 {
    animation: progress-fill-bounce 3s ease-out 1.9s forwards;
}

.progress-bar-3 {
    animation: progress-fill-elastic 3.5s ease-out 2.1s forwards;
}
</style>
