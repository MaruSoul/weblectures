@extends('layouts.app')

@section('title', 'Зміст курсу')

@section('content')
    <p class="crumbs">~/курс/веб-технології</p>
    <h1>Конспект курсу</h1>
    <p class="lead">
        Коротка теорія по темах, після кожної —
        тест із миттєвою перевіркою, відкрите запитання для самоконтролю та практичне завдання.
    </p>

    <div class="lecture-grid">
        @foreach ($lectures as $lecture)
            <article class="lecture-card">
                <span class="num">лекція №{{ $lecture['number'] }}</span>
                <h2><a href="{{ route('lectures.show', $lecture['slug']) }}">{{ $lecture['title'] }}</a></h2>
                <p>{{ $lecture['summary'] }}</p>
                <div class="topics">
                    @foreach (array_slice($lecture['topics'], 0, 4) as $topic)
                        <span class="tagchip">{{ $topic['chip'] ?? $topic['id'] }}</span>
                    @endforeach
                </div>
            </article>
        @endforeach
    </div>
@endsection
