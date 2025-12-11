@extends('layouts.master')
@section('page_title', 'Student Dashboard')
@section('content')

    <div class="card">
        <div class="card-header header-elements-inline">
            <h6 class="card-title">Student Dashboard</h6>
            {!! Qs::getPanelOptions() !!}
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    <h2>Welcome {{ Auth::user()->name }}!</h2>
                    <p>This is your Student Dashboard</p>
                </div>
            </div>

            <hr>

            <div class="row">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="card-title">My Classes</h6>
                            <p class="card-text">View your class and section details</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="card-title">My Results</h6>
                            <p class="card-text">Check your exam marks and grades</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="card-title">Payments</h6>
                            <p class="card-text">View your payment status and receipts</p>
                        </div>
                    </div>
                </div>
            </div>

            <hr>

            <!-- Exams Section -->
            <div class="row mt-4">
                <div class="col-md-12">
                    <h5>📝 Active Exams ({{ $total_exams ?? 0 }})</h5>
                </div>
            </div>

            @if($exams && $exams->count() > 0)
                <div class="row">
                    @foreach($exams->take(6) as $exam)
                        <div class="col-md-4 mb-3">
                            <div class="card border-left-primary">
                                <div class="card-body">
                                    <h6 class="card-title">{{ $exam->name ?? 'Exam' }}</h6>
                                    <p class="small text-muted mb-2">
                                        <strong>Term:</strong> {{ $exam->term ?? 'N/A' }}
                                    </p>
                                    <p class="small text-muted mb-2">
                                        <strong>Year:</strong> {{ $exam->year ?? date('Y') }}
                                    </p>
                                    <p class="small text-muted">
                                        <strong>Status:</strong> <span class="badge badge-success">Active</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="alert alert-info">No exams scheduled yet.</div>
            @endif

        </div>

    </div>

@endsection
