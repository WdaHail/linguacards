@extends('layouts.app')
@section('title', 'Учим: ' . $folder->name)

@push('styles')
<style>
    .study-wrapper { max-width: 560px; margin: 0 auto; }
</style>
@endpush

@section('content')
<div class="study-wrapper">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('folders.show', $folder) }}" class="btn btn-outline-secondary btn-sm">Выйти</a>
        <span class="text-muted small">{{ $progress['current'] }} / {{ $progress['total'] }}</span>
    </div>

    {{-- Progress --}}
    <div class="progress mb-4">
        <div class="progress-bar bg-dark"
             style="width: {{ ($progress['current'] - 1) / max($progress['total'], 1) * 100 }}%"></div>
    </div>

    <p class="text-muted small mb-3 text-center">
        {{ $folder->name }} &mdash; {{ strtoupper($folder->source_language) }} &rarr; {{ strtoupper($folder->target_language) }}
    </p>

    {{-- Flip card --}}
    <div class="card-flip mb-4" id="flipCard" onclick="flipCard()">
        <div class="card-flip-inner" id="flipInner">
            <div class="card-front">
                <div class="text-muted small text-uppercase mb-3 tracking-wide">{{ strtoupper($folder->source_language) }}</div>
                <h2 class="fw-bold mb-2">{{ $card->front }}</h2>
                @if($card->pronunciation)
                <div class="text-muted">{{ $card->pronunciation }}</div>
                @endif
                <div class="text-muted small mt-4">нажмите, чтобы перевернуть</div>
            </div>
            <div class="card-back">
                <div class="text-white-50 small text-uppercase mb-3">{{ strtoupper($folder->target_language) }}</div>
                <h3 class="fw-bold text-white mb-3">{{ $card->back }}</h3>
                @if($card->example)
                <p class="text-white-50 small fst-italic">"{{ $card->example }}"</p>
                @endif
            </div>
        </div>
    </div>

    {{-- Rating buttons (shown after flip) --}}
    <div id="ratingBlock" style="display:none">
        <p class="text-center text-muted small mb-3">Оцените свой ответ:</p>
        <div class="row g-2">
            <div class="col-3">
                <form method="POST" action="{{ route('study.review', [$folder, $card]) }}">
                    @csrf
                    <input type="hidden" name="quality" value="0">
                    <button class="btn btn-outline-danger w-100">
                        <div class="fw-semibold">Не помню</div>
                        <small class="text-muted">сброс</small>
                    </button>
                </form>
            </div>
            <div class="col-3">
                <form method="POST" action="{{ route('study.review', [$folder, $card]) }}">
                    @csrf
                    <input type="hidden" name="quality" value="2">
                    <button class="btn btn-outline-warning w-100">
                        <div class="fw-semibold">Сложно</div>
                        <small class="text-muted">скоро снова</small>
                    </button>
                </form>
            </div>
            <div class="col-3">
                <form method="POST" action="{{ route('study.review', [$folder, $card]) }}">
                    @csrf
                    <input type="hidden" name="quality" value="4">
                    <button class="btn btn-outline-primary w-100">
                        <div class="fw-semibold">Хорошо</div>
                        <small class="text-muted">{{ $card->interval }} дн.</small>
                    </button>
                </form>
            </div>
            <div class="col-3">
                <form method="POST" action="{{ route('study.review', [$folder, $card]) }}">
                    @csrf
                    <input type="hidden" name="quality" value="5">
                    <button class="btn btn-outline-success w-100">
                        <div class="fw-semibold">Легко</div>
                        <small class="text-muted">отлично</small>
                    </button>
                </form>
            </div>
        </div>
        <p class="text-muted small text-center mt-3">
            Повторений: {{ $card->repetitions }} &bull; Лёгкость: {{ round($card->easiness, 2) }} &bull; Осталось: {{ count($queue) }}
        </p>
    </div>

</div>
@endsection

@push('scripts')
<script>
var flipped = false;
function flipCard() {
    if (flipped) return;
    flipped = true;
    document.getElementById('flipCard').classList.add('flipped');
    setTimeout(function() {
        document.getElementById('ratingBlock').style.display = 'block';
    }, 400);
}
</script>
@endpush
