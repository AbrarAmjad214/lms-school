@extends('layouts.master')
@section('page_title', 'Question Papers')
@section('content')

<div class="card">
    <div class="card-header header-elements-inline">
        <h6 class="card-title">📝 Question Papers Management</h6>
        <div class="header-elements">
            <a href="{{ route('papers.create') }}" class="btn btn-sm btn-primary">
                <i class="icon-plus"></i> Create New Paper
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover table-sm">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Paper Title</th>
                    <th>Subject</th>
                    <th>Questions</th>
                    <th>Total Marks</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($papers as $paper)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <strong>{{ $paper->title }}</strong>
                        </td>
                        <td>{{ $paper->subject->name ?? 'N/A' }}</td>
                        <td>
                            <span class="badge badge-info">{{ $paper->total_questions }}</span>
                        </td>
                        <td>
                            <span class="badge badge-success">{{ $paper->total_marks }} Marks</span>
                        </td>
                        <td>
                            @if($paper->status == 'draft')
                                <span class="badge badge-warning">Draft</span>
                            @elseif($paper->status == 'published')
                                <span class="badge badge-success">Published</span>
                            @else
                                <span class="badge badge-secondary">Archived</span>
                            @endif
                        </td>
                        <td>{{ $paper->created_at->format('d M Y') }}</td>
                        <td class="text-right">
                            <div class="btn-group">
                                <a href="{{ route('papers.view', $paper->id) }}" 
                                   class="btn btn-sm btn-info" title="Preview">
                                    <i class="icon-eye"></i> View
                                </a>
                                <a href="{{ route('papers.edit', $paper->id) }}" 
                                   class="btn btn-sm btn-primary" title="Edit">
                                    <i class="icon-pencil"></i> Edit
                                </a>
                                <form action="{{ route('papers.destroy', $paper->id) }}" 
                                      method="POST" style="display:inline;"
                                      onclick="return confirm('Delete this paper?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                        <i class="icon-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">
                            No papers created yet. 
                            <a href="{{ route('papers.create') }}">Create your first paper</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
