@extends('layouts.master')
@section('page_title', 'Create Question Paper')
@section('content')

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header header-elements-inline">
                <h6 class="card-title">📝 Create Question Paper</h6>
            </div>

            <form action="{{ route('papers.store') }}" method="POST" class="form-validate">
                @csrf
                <div class="card-body">

                    <!-- Paper Title -->
                    <div class="form-group">
                        <label for="title">Paper Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror"
                               placeholder="e.g., Physics Paper 1 - Chapter 1-5"
                               value="{{ old('title') }}" required>
                        @error('title')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Subject Selection -->
                    <div class="form-group">
                        <label for="subject_id">Subject <span class="text-danger">*</span></label>
                        <select name="subject_id" id="subject_id" class="form-control @error('subject_id') is-invalid @enderror" required>
                            <option value="">-- Select Subject --</option>
                            @foreach($subjects as $subject)
                                <option value="{{ $subject->id }}" {{ old('subject_id') == $subject->id ? 'selected' : '' }}>
                                    {{ $subject->name }} ({{ $subject->my_class->name ?? 'N/A' }})
                                </option>
                            @endforeach
                        </select>
                        @error('subject_id')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Chapter Selection -->
                    <div class="form-group">
                        <label for="chapters">Select Chapters (Optional)</label>
                        <div id="chapters-container" class="border rounded p-3" style="max-height: 400px; overflow-y: auto;">
                            <p class="text-muted small">Select a subject first to see available chapters</p>
                        </div>
                    </div>

                    <!-- Total Marks -->
                    <div class="form-group">
                        <label for="total_marks">Total Marks <span class="text-danger">*</span></label>
                        <input type="number" name="total_marks" id="total_marks" class="form-control @error('total_marks') is-invalid @enderror"
                               placeholder="100"
                               value="{{ old('total_marks') }}" required min="1">
                        @error('total_marks')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Auto Generate Questions -->
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="auto_generate" id="auto_generate" value="1">
                            <strong>Auto-Generate Questions</strong> <span class="badge badge-info">NEW</span>
                        </label>
                        <p class="small text-muted mt-2">
                            ✓ Automatically add questions from selected chapters<br>
                            ✓ Distribute questions to meet total marks<br>
                            ✓ Questions are randomly selected
                        </p>
                    </div>

                    <!-- Number of Questions (if auto-generate) -->
                    <div class="form-group" id="num_questions_group" style="display: none;">
                        <label for="num_questions">Number of Questions to Generate</label>
                        <input type="number" name="num_questions" id="num_questions" class="form-control"
                               placeholder="10" value="10" min="1">
                        <small class="text-muted">Leave blank to auto-calculate based on total marks</small>
                    </div>

                    <!-- Description -->
                    <div class="form-group">
                        <label for="description">Description (Optional)</label>
                        <textarea name="description" id="description" class="form-control" rows="3"
                                  placeholder="Paper description or notes...">{{ old('description') }}</textarea>
                    </div>

                    <!-- Instructions -->
                    <div class="form-group">
                        <label for="instructions">Instructions to Students (Optional)</label>
                        <textarea name="instructions" id="instructions" class="form-control" rows="4"
                                  placeholder="e.g., Answer all questions. Show working for all calculations...">{{ old('instructions') }}</textarea>
                    </div>

                </div>

                <div class="card-footer text-right">
                    <a href="{{ route('papers.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="icon-plus"></i> Create Paper
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-light">
            <div class="card-header">
                <h6 class="card-title mb-0">📚 How to Create a Paper</h6>
            </div>
            <div class="card-body">
                <ol class="small">
                    <li>Enter paper title</li>
                    <li>Select subject</li>
                    <li>Choose chapters to include</li>
                    <li>Set total marks</li>
                    <li>Click "Create Paper"</li>
                    <li>Add questions in next step</li>
                    <li>Publish when ready</li>
                </ol>
            </div>
        </div>

        <div class="card bg-info text-white mt-3">
            <div class="card-body">
                <h6 class="card-title">💡 Tip</h6>
                <p class="small mb-0">
                    You can add questions manually or import from chapter books. Each question can have marks and types (short, long, MCQ, essay).
                </p>
            </div>
        </div>
    </div>
</div>

<script>
// Toggle auto-generate options
document.getElementById('auto_generate').addEventListener('change', function() {
    let numQuestionsGroup = document.getElementById('num_questions_group');
    let chaptersContainer = document.getElementById('chapters-container').parentElement;
    
    if (this.checked) {
        numQuestionsGroup.style.display = 'block';
        chaptersContainer.style.opacity = '0.6';
    } else {
        numQuestionsGroup.style.display = 'none';
        chaptersContainer.style.opacity = '1';
    }
});

// Load chapters when subject changes
document.getElementById('subject_id').addEventListener('change', function() {
    let subject_id = this.value;
    let container = document.getElementById('chapters-container');

    if (!subject_id) {
        container.innerHTML = '<p class="text-muted small">Select a subject first to see available chapters</p>';
        return;
    }

    // AJAX call to get chapters
    fetch('{{ route("get_chapters") }}?subject_id=' + subject_id)
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                container.innerHTML = '<p class="text-danger">Error: ' + data.error + '</p>';
                return;
            }

            let html = '';
            if (data.chapters && data.chapters.length > 0) {
                data.chapters.forEach(chapter => {
                    html += `
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="chapters[]" 
                                   value="${chapter.id}" id="chapter_${chapter.id}">
                            <label class="form-check-label" for="chapter_${chapter.id}">
                                <strong>${chapter.name}</strong>
                                <span class="badge badge-sm badge-secondary">${chapter.total_questions} Q</span>
                            </label>
                        </div>
                    `;
                });
            } else {
                html = '<p class="text-muted small">No chapters available for this subject</p>';
            }

            container.innerHTML = html;
        })
        .catch(error => {
            container.innerHTML = '<p class="text-danger">Error loading chapters</p>';
            console.error('Error:', error);
        });
});
</script>

@endsection
