@extends('layouts.master')
@section('page_title', 'Manage Books')
@section('content')

<div class="card">
    <div class="card-header header-elements-inline">
        <h6 class="card-title">📚 Book Library</h6>
        <div class="header-elements">
            <a href="{{ route('books.create') }}" class="btn btn-sm btn-primary">
                <i class="icon-plus"></i> Add New Book
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-block alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if($books->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover table-striped">
                <thead>
                    <tr>
                        <th style="width: 40px;">#</th>
                        <th>Book Name</th>
                        <th>Class</th>
                        <th>Author</th>
                        <th>Chapters</th>
                        <th>Questions</th>
                        <th style="width: 100px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($books as $book)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <strong>{{ $book->name }}</strong>
                                @if($book->extracted_data)
                                    <br>
                                    <small class="text-success">
                                        ✅ Auto-extracted: {{ $book->extracted_data['questions_created'] ?? 0 }} questions
                                    </small>
                                @endif
                            </td>
                            <td>{{ $book->my_class?->name ?? '-' }}</td>
                            <td>{{ $book->author ?? '-' }}</td>
                            <td>
                                <span class="badge badge-info">{{ $book->chapters->count() }}</span>
                            </td>
                            <td>
                                <span class="badge badge-success">
                                    {{ $book->chapters->sum(fn($c) => $c->chapter_questions->count()) }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('books.show', $book) }}" class="btn btn-sm btn-info" title="View">
                                        <i class="icon-eye"></i>
                                    </a>
                                    <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="icon-pencil"></i>
                                    </a>
                                    <form action="{{ route('books.destroy', $book) }}" method="POST" style="display: inline;" onsubmit="return confirm('Delete this book?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                            <i class="icon-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                📚 No books yet. <a href="{{ route('books.create') }}">Create one</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="card-footer">
            {{ $books->links() }}
        </div>
    @else
        <div class="card-body">
            <div class="text-center py-5">
                <p class="text-muted">📚 No books found</p>
                <a href="{{ route('books.create') }}" class="btn btn-primary">
                    <i class="icon-plus"></i> Create First Book
                </a>
            </div>
        </div>
    @endif

</div>

@endsection
