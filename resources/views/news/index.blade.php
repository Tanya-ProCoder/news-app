@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Последние новости</h1>
        <a href="{{ route('news.create') }}" class="btn btn-primary">Добавить новость</a>
    </div>
    
    @if($news->count() > 0)
        <div class="row">
            @foreach($news as $item)
            <div class="col-md-6 mb-4">
                <a href="{{ route('news.show', $item->id) }}" class="text-decoration-none">
                    <div class="card news-card h-100 shadow-sm">
                        @if($item->image)
                        <img src="data:image/jpeg;base64,{{ base64_encode($item->image) }}" 
                            class="card-img-top news-image" alt="{{ $item->title }}">
                        @endif
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title text-dark">{{ $item->title }}</h5>
                            <p class="card-text flex-grow-1 text-dark">{{ Str::limit($item->content, 150) }}</p>
                            <small class="text-muted mt-auto">Опубликовано: {{ $item->created_at->format('d.m.Y H:i') }}</small>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-info text-center">
            <h4>Новостей пока нет</h4>
            <p>Будьте первым, кто добавит новость!</p>
            <a href="{{ route('news.create') }}" class="btn btn-primary">Добавить первую новость</a>
        </div>
    @endif
</div>
@endsection