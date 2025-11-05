@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0">Dashboard</h4>
            </div>
            <div class="card-body p-4">
                <div class="row">
                    <div class="col-md-12">
                        <h5>Welcome, {{ $user['name'] }}!</h5>
                        <p class="text-muted">You are successfully logged in.</p>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-6">
                        <div class="card mb-3">
                            <div class="card-body">
                                <h6 class="card-title">User Information</h6>
                                <table class="table table-borderless mb-0">
                                    <tbody>
                                        <tr>
                                            <th width="40%">User ID:</th>
                                            <td>{{ $user['id'] }}</td>
                                        </tr>
                                        <tr>
                                            <th>Name:</th>
                                            <td>{{ $user['name'] }}</td>
                                        </tr>
                                        <tr>
                                            <th>Email:</th>
                                            <td>{{ $user['email'] }}</td>
                                        </tr>
                                        <tr>
                                            <th>Member Since:</th>
                                            <td>{{ \Carbon\Carbon::parse($user['created_at'])->format('M d, Y') }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card mb-3">
                            <div class="card-body">
                                <h6 class="card-title">API Token Information</h6>
                                <table class="table table-borderless mb-0">
                                    <tbody>
                                        <tr>
                                            <th width="40%">Token Status:</th>
                                            <td><span class="badge bg-success">Active</span></td>
                                        </tr>
                                        <tr>
                                            <th>Token Type:</th>
                                            <td>Bearer Token</td>
                                        </tr>
                                        <tr>
                                            <th>Token:</th>
                                            <td>
                                                <small class="text-muted">{{ Str::limit(session('auth_token'), 30) }}</small>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- <div class="row mt-3">
                    <div class="col-md-12">
                        <div class="alert alert-info" role="alert">
                            <strong>Note:</strong> Your API token is stored in your session and can be used to authenticate API requests.
                        </div>
                    </div>
                </div> --}}

                {{-- <div class="row mt-2">
                    <div class="col-md-12">
                        <h6>Quick Actions</h6>
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-danger">
                                Logout
                            </button>
                        </form>
                    </div>
                </div> --}}
            </div>
        </div>
    </div>
</div>
@endsection
