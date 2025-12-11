@extends('layouts.master')
@section('page_title', 'Parent Dashboard')
@section('content')

    <div class="card">
        <div class="card-header header-elements-inline">
            <h6 class="card-title">Parent Dashboard</h6>
            {!! Qs::getPanelOptions() !!}
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    <h2>Welcome {{ Auth::user()->name }}!</h2>
                    <p>This is your Parent Dashboard</p>
                </div>
            </div>

            <hr>

            <div class="row">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="card-title">My Children</h6>
                            <p class="card-text">View information about your children</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="card-title">Children Results</h6>
                            <p class="card-text">Check your children's exam results</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="card-title">Payments</h6>
                            <p class="card-text">View and manage school fees payments</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>

@endsection
