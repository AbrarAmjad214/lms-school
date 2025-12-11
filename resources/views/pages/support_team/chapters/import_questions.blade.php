@extends('layouts.master')
@section('page_title', 'Import Questions to Chapter')
@section('content')

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header header-elements-inline">
                <h6 class="card-title">📚 Import Questions to Chapter</h6>
            </div>

            <form action="{{ route('chapters.import_questions_store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="card-body">

                    <!-- Chapter Selection -->
                    <div class="form-group">
                        <label for="chapter_id">Select Chapter <span class="text-danger">*</span></label>
                        <select name="chapter_id" id="chapter_id" class="form-control @error('chapter_id') is-invalid @enderror" required>
                            <option value="">-- Select Chapter --</option>
                            @foreach(\App\Models\Chapter::orderBy('name')->get() as $chapter)
                                <option value="{{ $chapter->id }}" 
                                    {{ old('chapter_id', request('chapter_id')) == $chapter->id ? 'selected' : '' }}>
                                    {{ $chapter->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('chapter_id')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Upload CSV File -->
                    <div class="form-group">
                        <label for="csv_file">Upload CSV File <span class="text-danger">*</span></label>
                        <input type="file" name="csv_file" id="csv_file" class="form-control-file @error('csv_file') is-invalid @enderror"
                               accept=".csv" required>
                        <small class="text-muted d-block mt-2">
                            <strong>CSV Format:</strong> question, question_type, marks, answer, hints
                        </small>
                        <small class="text-muted d-block">
                            <strong>Example:</strong><br>
                            "What is 2+2?","short","1","4","Think about addition"<br>
                            "Explain gravity","long","5","Gravity is...",""
                        </small>
                        @error('csv_file')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Manual Entry -->
                    <hr>
                    <h6>Or Add Questions Manually</h6>

                    <div id="questions-container">
                        <div class="question-row">
                            <div class="row">
                                <div class="col-md-5">
                                    <input type="text" class="form-control mb-2" placeholder="Question" name="manual_questions[0][question]">
                                </div>
                                <div class="col-md-2">
                                    <select class="form-control mb-2" name="manual_questions[0][question_type]">
                                        <option value="short">Short</option>
                                        <option value="long">Long</option>
                                        <option value="mcq">MCQ</option>
                                        <option value="essay">Essay</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <input type="number" class="form-control mb-2" placeholder="Marks" name="manual_questions[0][marks]" value="1">
                                </div>
                                <div class="col-md-3">
                                    <button type="button" class="btn btn-sm btn-danger w-100 mb-2" onclick="removeQuestion(0)">Remove</button>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <textarea class="form-control mb-2" placeholder="Answer" name="manual_questions[0][answer]" rows="2"></textarea>
                                </div>
                                <div class="col-md-6">
                                    <textarea class="form-control mb-2" placeholder="Hints" name="manual_questions[0][hints]" rows="2"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="button" class="btn btn-sm btn-success mb-3" onclick="addQuestionRow()">
                        <i class="icon-plus"></i> Add Another Question
                    </button>

                </div>

                <div class="card-footer text-right">
                    <a href="{{ route('chapters.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="icon-upload"></i> Import Questions
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-light">
            <div class="card-header">
                <h6 class="card-title mb-0">📝 How to Use</h6>
            </div>
            <div class="card-body small">
                <h6>Option 1: CSV File</h6>
                <ol>
                    <li>Create CSV with columns: question, type, marks, answer, hints</li>
                    <li>Upload the file</li>
                    <li>Click Import</li>
                </ol>

                <h6 class="mt-3">Option 2: Manual</h6>
                <ol>
                    <li>Fill question details below</li>
                    <li>Click "Add Another Question"</li>
                    <li>Submit form</li>
                </ol>
            </div>
        </div>

        <div class="card bg-info text-white mt-3">
            <div class="card-body">
                <h6>💡 Tip</h6>
                <p class="small mb-0">
                    Import questions once, then auto-generate papers as many times as needed!
                </p>
            </div>
        </div>
    </div>
</div>

<script>
let questionCount = 1;

function addQuestionRow() {
    let html = `
        <div class="question-row">
            <div class="row">
                <div class="col-md-5">
                    <input type="text" class="form-control mb-2" placeholder="Question" name="manual_questions[${questionCount}][question]">
                </div>
                <div class="col-md-2">
                    <select class="form-control mb-2" name="manual_questions[${questionCount}][question_type]">
                        <option value="short">Short</option>
                        <option value="long">Long</option>
                        <option value="mcq">MCQ</option>
                        <option value="essay">Essay</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="number" class="form-control mb-2" placeholder="Marks" name="manual_questions[${questionCount}][marks]" value="1">
                </div>
                <div class="col-md-3">
                    <button type="button" class="btn btn-sm btn-danger w-100 mb-2" onclick="removeQuestion(${questionCount})">Remove</button>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <textarea class="form-control mb-2" placeholder="Answer" name="manual_questions[${questionCount}][answer]" rows="2"></textarea>
                </div>
                <div class="col-md-6">
                    <textarea class="form-control mb-2" placeholder="Hints" name="manual_questions[${questionCount}][hints]" rows="2"></textarea>
                </div>
            </div>
        </div>
    `;
    document.getElementById('questions-container').insertAdjacentHTML('beforeend', html);
    questionCount++;
}

function removeQuestion(index) {
    let rows = document.querySelectorAll('.question-row');
    if(rows.length > 1) {
        rows[index].remove();
    } else {
        alert('آخری سوال کو ہٹایا نہیں جا سکتا!');
    }
}
</script>

@endsection
