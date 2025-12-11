@extends('layouts.master')
@section('page_title', 'Edit Paper: ' . $paper->title)
@section('content')

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header header-elements-inline">
                <h6 class="card-title">Edit Paper: {{ $paper->title }}</h6>
                <div class="header-elements">
                    <span class="badge badge-lg 
                        @if($paper->status == 'draft') badge-warning
                        @elseif($paper->status == 'published') badge-success
                        @else badge-secondary @endif">
                        {{ ucfirst($paper->status) }}
                    </span>
                </div>
            </div>

            <!-- Paper Info -->
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Subject:</strong> {{ $paper->subject->name }}</p>
                        <p><strong>Total Questions:</strong> {{ $paper->total_questions }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Total Marks:</strong> {{ $paper->total_marks }}</p>
                        <p><strong>Created:</strong> {{ $paper->created_at->format('d M Y H:i') }}</p>
                    </div>
                </div>

                <hr>

                <!-- Update Paper Details -->
                <form action="{{ route('papers.update', $paper->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="title">Paper Title</label>
                        <input type="text" name="title" id="title" class="form-control"
                               value="{{ $paper->title }}" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="status">Status</label>
                                <select name="status" id="status" class="form-control">
                                    <option value="draft" {{ $paper->status == 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="published" {{ $paper->status == 'published' ? 'selected' : '' }}>Published</option>
                                    <option value="archived" {{ $paper->status == 'archived' ? 'selected' : '' }}>Archived</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="total_marks">Total Marks</label>
                                <input type="number" name="total_marks" id="total_marks" class="form-control"
                                       value="{{ $paper->total_marks }}" readonly style="background-color: #f5f5f5;">
                                <small class="text-muted">Auto-calculated from questions</small>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="instructions">Instructions to Students</label>
                        <textarea name="instructions" id="instructions" class="form-control" rows="3">{{ $paper->instructions }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="icon-checkmark"></i> Update Paper Details
                    </button>
                </form>
            </div>
        </div>

        <!-- Questions Section -->
        <div class="card mt-3">
            <div class="card-header header-elements-inline">
                <h6 class="card-title">📋 Questions ({{ $paper->total_questions }})</h6>
                <div class="header-elements">
                    <button type="button" class="btn btn-sm btn-success" data-toggle="modal" data-target="#addQuestionModal">
                        <i class="icon-plus"></i> Add Question
                    </button>
                </div>
            </div>

            @if($paper->questions->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th width="50">#</th>
                                <th>Question</th>
                                <th width="80">Type</th>
                                <th width="60">Marks</th>
                                <th width="100">Chapter</th>
                                <th width="80">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($paper->questions as $q)
                                <tr>
                                    <td>{{ $q->question_number }}</td>
                                    <td>
                                        <strong>{{ Str::limit($q->question, 60) }}</strong>
                                        @if($q->hints)
                                            <br><small class="text-muted">Hints: {{ Str::limit($q->hints, 50) }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge badge-sm 
                                            @if($q->question_type == 'short') badge-info
                                            @elseif($q->question_type == 'long') badge-warning
                                            @elseif($q->question_type == 'mcq') badge-success
                                            @else badge-secondary @endif">
                                            {{ ucfirst($q->question_type) }}
                                        </span>
                                    </td>
                                    <td><strong>{{ $q->marks }}</strong></td>
                                    <td>{{ $q->chapter->name ?? '-' }}</td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-icon btn-danger" 
                                                onclick="deleteQuestion({{ $q->id }})"
                                                title="Delete">
                                            <i class="icon-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="card-body">
                    <p class="text-muted text-center">No questions added yet. Click "Add Question" to start.</p>
                </div>
            @endif
        </div>

        <!-- Action Buttons -->
        <div class="mt-3">
            <a href="{{ route('papers.view', $paper->id) }}" class="btn btn-info" target="_blank">
                <i class="icon-eye"></i> Preview Paper
            </a>
            @if($paper->status == 'draft')
                <button type="button" class="btn btn-success" onclick="publishPaper({{ $paper->id }})">
                    <i class="icon-checkmark"></i> Publish Paper
                </button>
            @endif
            <a href="{{ route('papers.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="col-md-4">
        <div class="card bg-light">
            <div class="card-header">
                <h6 class="card-title mb-0">📊 Paper Summary</h6>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-6">
                        <p class="small mb-2">Total Questions</p>
                        <h4 class="text-primary">{{ $paper->total_questions }}</h4>
                    </div>
                    <div class="col-6">
                        <p class="small mb-2">Total Marks</p>
                        <h4 class="text-success">{{ $paper->total_marks }}</h4>
                    </div>
                </div>

                <hr>

                <p class="small mb-2"><strong>Chapters Included:</strong></p>
                @if($chapters->count() > 0)
                    <ul class="list-unstyled small">
                        @foreach($chapters as $chapter)
                            <li>
                                <i class="icon-book"></i> {{ $chapter->name }}
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted small">No chapters selected</p>
                @endif
            </div>
        </div>

        <div class="card bg-info text-white mt-3">
            <div class="card-body">
                <h6 class="card-title">💡 Tips</h6>
                <ul class="small list-unstyled">
                    <li>✓ Add questions one by one</li>
                    <li>✓ Set correct marks per question</li>
                    <li>✓ Add model answers (optional)</li>
                    <li>✓ Preview before publishing</li>
                    <li>✓ Publish when ready for use</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Add Question Modal -->
<div class="modal fade" id="addQuestionModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Question</h5>
                <button type="button" class="close" data-dismiss="modal">×</button>
            </div>

            <form id="addQuestionForm">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Question Text <span class="text-danger">*</span></label>
                        <textarea name="question" class="form-control" rows="3" required></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Question Type <span class="text-danger">*</span></label>
                                <select name="question_type" class="form-control" required>
                                    <option value="short">Short Answer</option>
                                    <option value="long">Long Answer</option>
                                    <option value="mcq">Multiple Choice</option>
                                    <option value="essay">Essay</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Marks <span class="text-danger">*</span></label>
                                <input type="number" name="marks" class="form-control" min="1" value="1" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Chapter (Optional)</label>
                        <select name="chapter_id" class="form-control">
                            <option value="">-- Select Chapter --</option>
                            @foreach($chapters as $chapter)
                                <option value="{{ $chapter->id }}">{{ $chapter->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Model Answer (Optional)</label>
                        <textarea name="answer" class="form-control" rows="2"></textarea>
                    </div>

                    <div class="form-group">
                        <label>Hints (Optional)</label>
                        <textarea name="hints" class="form-control" rows="2"></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="submitAddQuestion()">Add Question</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function submitAddQuestion() {
    let form = document.getElementById('addQuestionForm');
    let formData = new FormData(form);

    fetch('{{ route("papers.add_question", $paper->id) }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Question added successfully!');
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        alert('Error adding question');
        console.error('Error:', error);
    });
}

function deleteQuestion(questionId) {
    if (confirm('Delete this question?')) {
        fetch('{{ route("papers.delete_question", ":id") }}'.replace(':id', questionId), {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        });
    }
}

function publishPaper(paperId) {
    if (confirm('Publish this paper? You can still edit it later.')) {
        window.location.href = '{{ route("papers.publish", ":id") }}'.replace(':id', paperId);
    }
}
</script>

@endsection
