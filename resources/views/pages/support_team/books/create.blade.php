@extends('layouts.master')
@section('page_title', 'Create New Book')
@section('content')

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header header-elements-inline">
                <h6 class="card-title">📚 Create New Book with Auto-Question Extraction</h6>
            </div>

            <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="card-body">

                    <!-- Book Name -->
                    <div class="form-group">
                        <label for="name">Book Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}" placeholder="e.g., Mathematics Grade 10" required>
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
                                <option value="{{ $class->id }}" {{ old('my_class_id') == $class->id ? 'selected' : '' }}>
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
                               value="{{ old('author') }}" placeholder="e.g., John Smith">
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
                            <small class="text-muted d-block">Paste book text here - questions will be automatically extracted</small>
                        </label>
                        <textarea name="content" id="content" class="form-control @error('content') is-invalid @enderror"
                                  rows="12" placeholder="Paste book content here...&#10;&#10;Format Examples:&#10;Chapter 1: Introduction&#10;Q1: What is mathematics?&#10;Q2: Explain the importance of algebra&#10;&#10;Chapter 2: Basic Concepts&#10;Q1: Define variables&#10;Q2: What are equations?">{{ old('content') }}</textarea>
                        @error('content')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                        <small class="text-muted d-block mt-2">
                            💡 <strong>Tip:</strong> System will automatically detect:<br>
                            • Chapters (Chapter X, باب, Lesson, etc)<br>
                            • Questions (Q1, Question:, سوال, etc)<br>
                            • Question types (long questions get 5 marks, short get 2 marks)<br>
                            Creates chapters and questions automatically
                        </small>
                    </div>

                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="icon-check"></i> Create Book & Extract Questions
                    </button>
                    <a href="{{ route('books.index') }}" class="btn btn-secondary">Cancel</a>
                </div>

            </form>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-light">
            <div class="card-header">
                <h6 class="card-title">📋 Instructions</h6>
            </div>
            <div class="card-body">
                <p><strong>How to use:</strong></p>
                <ol>
                    <li>Enter book name</li>
                    <li>Select class</li>
                    <li>Add author (optional)</li>
                    <li>Paste complete book content</li>
                    <li>System will auto-detect and create:
                        <ul>
                            <li>Chapters</li>
                            <li>Questions</li>
                            <li>Question types</li>
                            <li>Marks</li>
                        </ul>
                    </li>
                </ol>

                <hr>

                <p><strong>Content Format:</strong></p>
                <pre style="background: #f5f5f5; padding: 10px; border-radius: 4px; font-size: 11px;">
Chapter 1: Algebra
Q1: What is algebra?
Q2: Define variables
Q3: Explain linear equations

Chapter 2: Geometry
Q1: What is a triangle?
Q2: Describe different types of triangles
Q3: How do you find the area?
                </pre>

                <p class="text-muted mt-3"><small>✅ Questions are created in chapters automatically with proper marks calculation</small></p>
            </div>
        </div>
    </div>
</div>

@endsection
