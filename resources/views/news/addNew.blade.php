@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">{{ isset($news) ? 'Редактировать новость' : 'Добавить новость' }}</h4>
                </div>
                <div class="card-body">
                    <form action="{{ isset($news) ? route('news.update', $news->id) : route('news.store') }}" 
                          method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="title" class="form-label">Заголовок:</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                   id="title" name="title" 
                                   value="{{ old('title', $news->title ?? '') }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="content" class="form-label">Содержание:</label>
                            <textarea class="form-control @error('content') is-invalid @enderror" 
                                      id="content" name="content" rows="6" required>{{ old('content', $news->content ?? '') }}</textarea>
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="image" class="form-label">Изображение:</label>
                            <input type="file" class="form-control @error('image') is-invalid @enderror" 
                                   id="image" name="image" accept="image/*">
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            
                            @if(isset($news) && $news->image)
                                <div class="mt-2">
                                    <p class="text-muted">Текущее изображение:</p>
                                    <img src="data:image/jpeg;base64,{{ base64_encode($news->image) }}" 
                                         alt="Current image" class="img-thumbnail" style="max-height: 200px;">
                                </div>
                                <small class="form-text text-muted">Выберите новое изображение, чтобы заменить текущее</small>
                            @endif
                        </div>
                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                {{ isset($news) ? 'Обновить новость' : 'Добавить новость' }}
                            </button>
                            <a href="{{ isset($news) ? route('news.show', $news->id) : route('news.index') }}" 
                               class="btn btn-secondary">Отмена</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection