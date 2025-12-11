@extends('layouts.master')
@section('page_title', 'Edit Book - ' . $book->name)
@section('content')

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header header-elements-inline">
                <h6 class="card-title">✏️ Edit Book</h6>
            </div>

            <form action="{{ route('books.update', $book) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="card-body">

                    <!-- Book Name -->
                    <div class="form-group">
                        <label for="name">Book Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $book->name) }}" placeholder="e.g., Mathematics Grade 10" required>
                        @error('name')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Class Selection -->
                    <div class="form-group">
                        <label for="my_class_id">Select Class <span class="text-danger">*</span></label>
                        <select name="my_class_id" id="my_class_id" class="form-control @error('my_class_id') is-invalid @enderror" required>
                            <option value="">-- Select Class --</option>
                            @foreach(\App\Models\MyClass::orderBy('name')->get() as $class)
                                <option value="{{ $class->id }}" {{ old('my_class_id', $book->my_class_id) == $class->id ? 'selected' : '' }}>
                                    {{ $class->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('my_class_id')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Author -->
                    <div class="form-group">
                        <label for="author">Author</label>
                        <input type="text" name="author" id="author" class="form-control @error('author') is-invalid @enderror"
                               value="{{ old('author', $book->author) }}" placeholder="e.g., John Smith">
                        @error('author')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Book PDF upload -->
                    <div class="form-group">
                        <label for="pdf_file">Upload PDF (optional)</label>
                        <input type="file" name="pdf_file" id="pdf_file" class="form-control-file @error('pdf_file') is-invalid @enderror"
                               accept="application/pdf">
                        <small class="text-muted d-block mt-2">If you upload a PDF, the system will try to extract questions automatically.</small>
                        @error('pdf_file')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Book Content / Text for Question Extraction -->
                    <div class="form-group">
                        <label for="content">
                            Book Content
                            <small class="text-muted d-block">Update book text here - you can re-extract questions after saving</small>
                        </label>
                        <textarea name="content" id="content" class="form-control @error('content') is-invalid @enderror"
                                  rows="12">{{ old('content', $book->content) }}</textarea>
                        @error('content')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                        <small class="text-muted d-block mt-2">
                            💡 <strong>Tip:</strong> After updating content, you can re-extract questions on the book detail page
                        </small>
                    </div>

                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="icon-check"></i> Update Book
                    </button>
                    <a href="{{ route('books.show', $book) }}" class="btn btn-secondary">Cancel</a>
                </div>

            </form>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-light">
            <div class="card-header">
                <h6 class="card-title">📋 Book Info</h6>
            </div>
            <div class="card-body">
                <p><strong>Current Status:</strong></p>
                <ul>
                    <li>Chapters: <strong>{{ $book->chapters->count() }}</strong></li>
                    <li>Questions: <strong>{{ $book->chapters->sum(fn($c) => $c->chapter_questions->count()) }}</strong></li>
                </ul>

                @if($book->extracted_data)
                    <hr>
                    <p><small class="text-muted">Last extracted: {{ $book->extracted_data['processing_date'] ?? 'N/A' }}</small></p>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
