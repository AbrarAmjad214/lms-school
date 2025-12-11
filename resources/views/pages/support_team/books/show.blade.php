@extends('layouts.master')
@section('page_title', 'Book Details - ' . $book->name)
@section('content')

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header header-elements-inline">
                <h6 class="card-title">📚 {{ $book->name }}</h6>
                <div class="header-elements">
                    <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-warning">
                        <i class="icon-pencil"></i> Edit
                    </a>
                    <a href="{{ route('books.index') }}" class="btn btn-sm btn-secondary">
                        <i class="icon-arrow-left"></i> Back
                    </a>
                </div>
            </div>

            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-3">Book Name:</dt>
                    <dd class="col-sm-9"><strong>{{ $book->name }}</strong></dd>

                    <dt class="col-sm-3">Class:</dt>
                    <dd class="col-sm-9">{{ $book->my_class?->name ?? '-' }}</dd>

                    <dt class="col-sm-3">Author:</dt>
                    <dd class="col-sm-9">{{ $book->author ?? '-' }}</dd>

                    @if($book->extracted_data)
                        <dt class="col-sm-3">Auto-Extracted:</dt>
                        <dd class="col-sm-9">
                            <span class="badge badge-success">
                                ✅ {{ $book->extracted_data['questions_created'] ?? 0 }} questions extracted
                            </span>
                            <br>
                            <small class="text-muted">Date: {{ $book->extracted_data['processing_date'] ?? 'N/A' }}</small>
                        </dd>
                    @endif
                </dl>

                <hr>

                @if($book->content)
                    <h6>📖 Book Content</h6>
                    <div style="max-height: 300px; overflow-y: auto; background: #f5f5f5; padding: 10px; border-radius: 4px; white-space: pre-wrap; font-size: 12px;">
                        {{ substr($book->content, 0, 500) }}{{ strlen($book->content) > 500 ? '...' : '' }}
                    </div>
                    <small class="text-muted d-block mt-2">{{ strlen($book->content) }} characters total</small>
                @else
                    <p class="text-muted">No content available</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Chapters Summary -->
        <div class="card">
            <div class="card-header">
                <h6 class="card-title">📑 Chapters & Questions</h6>
            </div>
            <div class="card-body">
                @if($book->chapters->count() > 0)
                    <ul class="list-unstyled">
                        @foreach($book->chapters as $chapter)
                            <li class="mb-3 pb-3" style="border-bottom: 1px solid #eee;">
                                <strong>{{ $chapter->name }}</strong><br>
                                <small class="text-success">
                                    📝 {{ $chapter->chapter_questions->count() }} questions
                                </small>
                            </li>
                        @endforeach
                    </ul>

                    <div class="text-center">
                        <p>
                            <strong>Total Chapters:</strong> {{ $book->chapters->count() }}<br>
                            <strong>Total Questions:</strong> {{ $book->chapters->sum(fn($c) => $c->chapter_questions->count()) }}
                        </p>
                    </div>

                    <hr>

                    <form action="{{ route('books.re_extract', $book) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-info w-100" onclick="return confirm('Re-extract questions from content?');">
                            <i class="icon-refresh"></i> Re-extract Questions
                        </button>
                    </form>
                @else
                    <p class="text-muted text-center">No chapters created yet</p>
                    @if($book->content)
                        <form action="{{ route('books.re_extract', $book) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-success w-100">
                                <i class="icon-magic-wand"></i> Extract from Content
                            </button>
                        </form>
                    @endif
                @endif
            </div>
        </div>

        <!-- Actions -->
        <div class="card">
            <div class="card-header">
                <h6 class="card-title">Actions</h6>
            </div>
            <div class="card-body">
                <a href="{{ route('books.edit', $book) }}" class="btn btn-warning btn-block mb-2">
                    <i class="icon-pencil"></i> Edit Book
                </a>
                <form action="{{ route('books.destroy', $book) }}" method="POST" onsubmit="return confirm('Delete this book?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-block">
                        <i class="icon-trash"></i> Delete Book
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
