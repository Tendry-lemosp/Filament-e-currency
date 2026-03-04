@extends('layouts.auth')

@section('title', 'Accounts')

@section('content')

<div class="row">
        <!-- Recent Orders start -->
        <div class="col-sm-12">
            <div class="card table-card">
                <div class="card-header">
                    <h5>Your accounts</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table">
                            <tr>
                                <th>Number</th>
                                <th>Balance</th>
                                <th colspan="3">Ations</th>
                            </tr>
                            @foreach ($accounts as $account)
                                <tr>
                                    <td>{{ $account->number }}</td>
                                    <td>{{ number_format($account->balance, 2, '.', ' ') }} {{ $account->devise->symbol }}</td>
                                    <td><a href="#" class="btn btn-info"><i class="ph ph-eye"></i> View</a></td>
                                    <td><a href="#" class="btn btn-success"><i class="ph ph-note-pencil"></i> Edit</a></td>
                                    <td><a href="#" class="btn btn-danger"><i class="ph ph-trash"></i> Delete</a></td>
                                </tr>
                            @endforeach
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!-- Recent Orders end -->
    </div>

@endsection