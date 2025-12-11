@extends('layouts.master')
@section('page_title', 'Accountant Dashboard')
@section('content')

    <div class="card">
        <div class="card-header header-elements-inline">
            <h6 class="card-title">Accountant Dashboard</h6>
            {!! Qs::getPanelOptions() !!}
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    <h2>Welcome {{ Auth::user()->name }}!</h2>
                    <p>This is your Accountant Dashboard</p>
                </div>
            </div>

            <hr>

            <div class="row">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="card-title">Manage Payments</h6>
                            <p class="card-text">Process student fee payments</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="card-title">Payment Records</h6>
                            <p class="card-text">View payment history and records</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="card-title">Receipts</h6>
                            <p class="card-text">Generate and print payment receipts</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>

@endsection
