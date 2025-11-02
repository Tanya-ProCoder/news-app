@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                @if($news->image)
                <img src="data:image/jpeg;base64,{{ base64_encode($news->image) }}" 
                     class="card-img-top" alt="{{ $news->title }}" style="max-height: 500px; object-fit: cover;">
                @endif
                
                <div class="card-body">
                    <h1 class="card-title">{{ $news->title }}</h1>
                    <p class="text-muted">
                        Опубликовано: {{ $news->created_at->format('d.m.Y H:i') }}
                        @if($news->updated_at != $news->created_at)
                            <br>Обновлено: {{ $news->updated_at->format('d.m.Y H:i') }}
                        @endif
                    </p>
                    
                    <div class="news-content card-text">
                        {!! nl2br(e($news->content)) !!}
                    </div>
                    
                    <div class="mt-4 d-flex gap-2">
                        <a href="{{ route('news.edit', $news->id) }}" class="btn btn-warning">Edit New</a>
                        <a href="{{ route('news.index') }}" class="btn btn-secondary">Назад к списку</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection