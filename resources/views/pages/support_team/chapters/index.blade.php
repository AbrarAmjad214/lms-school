@extends('layouts.master')

@section('title', 'Chapters')

@section('content')

<div class="page-header page-header-light shadow">
    <div class="breadcrumb-line use-FlexWrap">
        <ul class="breadcrumb">
            <li><a href="{{ route('home') }}"><i class="icon-home2"></i> Home</a></li>
            <li class="active"><span>Chapters</span></li>
        </ul>
    </div>

    <div class="page-header-content header-elements-md-inline">
        <div class="page-title d-flex">
            <h4>
                <i class="icon-arrow-left52 mr-2"></i>
                <span class="font-weight-semibold">Manage Chapters</span>
            </h4>
        </div>
    </div>
</div>

<div class="content">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header header-elements-inline">
                    <h5 class="card-title">{{ $chapters->total() }} Chapters</h5>
                    <div class="header-elements">
                        <a href="{{ route('chapters.import_questions_form') }}" class="btn btn-primary btn-sm">
                            <i class="icon-upload"></i> Import Questions
                        </a>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr class="table-active">
                                <th>ID</th>
                                <th>Name</th>
                                <th>Book</th>
                                <th>Subject</th>
                                <th>Questions</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($chapters as $chapter)
                                <tr>
                                    <td><strong>#{{ $chapter->id }}</strong></td>
                                    <td>{{ $chapter->name }}</td>
                                    <td>{{ $chapter->book->name ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge badge-info">{{ $chapter->subject->name ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        <span class="badge badge-success">
                                            {{ $chapter->chapter_questions()->count() }} سوالات
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="list-icons">
                                            <a href="{{ route('chapters.import_questions_form') }}?chapter_id={{ $chapter->id }}" 
                                               class="list-icons-item" title="Add Questions">
                                                <i class="icon-plus-circle2"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">
                                        <em>کوئی chapters نہیں ملے</em>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($chapters->hasPages())
                    <div class="card-footer d-flex justify-content-between align-items-center">
                        <span class="text-muted">Showing {{ $chapters->firstItem() }} to {{ $chapters->lastItem() }} of {{ $chapters->total() }} chapters</span>
                        {{ $chapters->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
