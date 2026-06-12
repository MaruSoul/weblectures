@extends('layouts.app')

@section('title', 'Лекція ' . $lecture['number'] . ' — ' . $lecture['title'])

@section('content')
    <p class="crumbs"><a href="{{ route('lectures.index') }}">~/курс</a>/лекція-{{ $lecture['number'] }}</p>
    <h1>{{ $lecture['title'] }}</h1>
    <p class="lead">{{ $lecture['summary'] }}</p>

    <div class="lecture-layout" style="margin-top: 30px;">
        <nav class="topic-nav" aria-label="Теми лекції">
            <div class="label">&lt;зміст&gt;</div>
            <ol>
                @foreach ($lecture['topics'] as $topic)
                    <li><a href="#{{ $topic['id'] }}">{{ $topic['title'] }}</a></li>
                @endforeach
            </ol>
        </nav>

        <div>
            @foreach ($lecture['topics'] as $tIndex => $topic)
                <section class="topic" id="{{ $topic['id'] }}">
                    <span class="tagchip">тема {{ $lecture['number'] }}.{{ $tIndex + 1 }}</span>
                    <h2 style="margin-top:12px;">{{ $topic['title'] }}</h2>

                    {!! $topic['content'] !!}

                    @if (!empty($topic['quiz']))
                        <div class="check-block">
                            <div class="label"><span class="tagchip">тест</span></div>
                            @foreach ($topic['quiz'] as $qIndex => $q)
                                <div class="quiz-q" data-correct="{{ base64_encode((string) $q['correct']) }}">
                                    <p class="qtext">{{ $qIndex + 1 }}. {{ $q['q'] }}</p>
                                    @foreach ($q['options'] as $oIndex => $option)
                                        <label>
                                            <input type="radio"
                                                   name="q-{{ $topic['id'] }}-{{ $qIndex }}"
                                                   value="{{ $oIndex }}">
                                            <span>{{ $option }}</span>
                                        </label>
                                    @endforeach
                                    <button type="button" class="btn" data-check>Перевірити</button>
                                    <p class="verdict" aria-live="polite"></p>
                                    @if (!empty($q['explain']))
                                        <p class="explain">💡 {{ $q['explain'] }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @if (!empty($topic['open']))
                        <div class="check-block open-q">
                            <div class="label"><span class="tagchip">відкрите запитання</span></div>
                            @foreach ($topic['open'] as $open)
                                <p class="qtext">{{ $open['q'] }}</p>
                                <textarea placeholder="Сформулюй відповідь своїми словами — це і є найкраще тренування…"></textarea>
                                <details>
                                    <summary>Звірити з орієнтовною відповіддю</summary>
                                    <div class="model">{!! $open['model'] !!}</div>
                                </details>
                            @endforeach
                        </div>
                    @endif

                    @if (!empty($topic['practice']))
                        <div class="practice">
                            <p class="ptitle">🛠 Практика</p>
                            <div>{!! $topic['practice']['task'] !!}</div>
                            @if (!empty($topic['practice']['hints']))
                                <details>
                                    <summary>Підказки</summary>
                                    <ul>
                                        @foreach ($topic['practice']['hints'] as $hint)
                                            <li>{!! $hint !!}</li>
                                        @endforeach
                                    </ul>
                                </details>
                            @endif
                        </div>
                    @endif
                </section>
            @endforeach

            <div class="pager">
                <span>
                    @if ($neighbours['prev'])
                        <a href="{{ route('lectures.show', $neighbours['prev']['slug']) }}">← Лекція {{ $neighbours['prev']['number'] }}: {{ $neighbours['prev']['title'] }}</a>
                    @endif
                </span>
                <span>
                    @if ($neighbours['next'])
                        <a href="{{ route('lectures.show', $neighbours['next']['slug']) }}">Лекція {{ $neighbours['next']['number'] }}: {{ $neighbours['next']['title'] }} →</a>
                    @endif
                </span>
            </div>
        </div>
    </div>
@endsection
