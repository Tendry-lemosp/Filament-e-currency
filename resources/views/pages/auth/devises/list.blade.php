@extends('layouts.auth')

@section('title', 'Devises')

@section('content')

    <div class="row">
        <!-- Recent Orders start -->
        <div class="col-sm-12">
            <div class="card table-card">
                <div class="card-header">
                    <h5>Recent devises</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table">
                            <tr>
                                <th>Name</th>
                                <th>Code</th>
                                <th>Symbol</th>
                                {{-- <th>Is default</th> --}}
                                <th colspan="3">Ations</th>
                            </tr>
                            @foreach ($devises as $devise)
                                <tr>
                                    <td>{{ $devise->name }}</td>
                                    <td>{{ $devise->code }}</td>
                                    <td>{{ $devise->symbol }}</td>
                                    {{-- <td>{{ $devise->isDefault }}</td> --}}
                                    <td><a href="#" class="btn btn-info"><i class="ph ph-eye"></i> View</a></td>
                                    @can('access-admin', 'admin')
                                        <td><a href="#" class="btn btn-success"><i class="ph ph-note-pencil"></i> Edit</a></td>
                                        <td><a href="#" class="btn btn-danger"><i class="ph ph-trash"></i> Delete</a></td>
                                    @endcan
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
