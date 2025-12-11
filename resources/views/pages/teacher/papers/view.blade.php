@extends('layouts.master')
@section('page_title', 'Preview: ' . $paper->title)
@section('content')

<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-md-8">
            <h3>{{ $paper->title }}</h3>
            <p class="text-muted">Subject: <strong>{{ $paper->subject->name }}</strong></p>
        </div>
        <div class="col-md-4 text-right">
            <button onclick="window.print()" class="btn btn-sm btn-primary">
                <i class="icon-printer"></i> Print
            </button>
            <a href="{{ route('papers.edit', $paper->id) }}" class="btn btn-sm btn-secondary">
                <i class="icon-pencil"></i> Edit
            </a>
        </div>
    </div>

    <!-- Question Paper Content -->
    <div class="card">
        <div class="card-body" style="background-color: white;">

            <!-- Header -->
            <div style="text-align: center; border-bottom: 2px solid #333; padding-bottom: 15px; margin-bottom: 20px;">
                <h4 style="margin: 0;">{{ config('app.name', 'School') }}</h4>
                <h5 style="margin: 5px 0;">{{ $paper->title }}</h5>
                <p style="margin: 5px 0;">Subject: <strong>{{ $paper->subject->name }}</strong></p>
                <p style="margin: 5px 0;">Total Marks: <strong>{{ $paper->total_marks }}</strong> | Time: (As per schedule)</p>
            </div>

            <!-- Instructions -->
            @if($paper->instructions)
                <div style="margin-bottom: 25px;">
                    <h6 style="font-weight: bold; border-bottom: 1px solid #999; padding-bottom: 5px;">
                        Instructions to Candidates:
                    </h6>
                    <p style="margin: 10px 0; line-height: 1.6;">
                        {{ $paper->instructions }}
                    </p>
                </div>
            @endif

            <!-- Questions -->
            <div style="margin-top: 30px;">
                @foreach($paper->questions as $question)
                    <div style="margin-bottom: 25px; padding-bottom: 15px; border-bottom: 1px solid #ddd;">
                        <!-- Question Number and Text -->
                        <p style="margin: 0; line-height: 1.8;">
                            <strong>Q{{ $question->question_number }})&nbsp;</strong>
                            {{ $question->question }}
                            <span style="float: right; color: #666;">
                                ({{ $question->marks }} mark{{ $question->marks > 1 ? 's' : '' }})
                            </span>
                        </p>

                        <!-- Answer Space -->
                        <div style="margin-top: 40px; border-bottom: 1px dotted #999; height: 60px;"></div>

                        <!-- Model Answer (hidden from print by default) -->
                        @if($question->answer)
                            <div style="margin-top: 10px; padding: 10px; background-color: #f9f9f9; display: none;" class="model-answer">
                                <small><strong>Model Answer:</strong> {{ $question->answer }}</small>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            <!-- Footer -->
            <div style="margin-top: 50px; text-align: center; color: #999; font-size: 12px;">
                <p>--- END OF PAPER ---</p>
            </div>

        </div>
    </div>
</div>

<style>
    @media print {
        .btn, .header-elements, .header-elements-inline, .card-header {
            display: none !important;
        }
        body {
            background-color: white;
        }
        .card {
            border: none;
            box-shadow: none;
        }
    }
</style>

@endsection
