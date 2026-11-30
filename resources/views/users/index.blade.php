@extends('layouts.app')

@section('content')
    <section class="page-header">
        <span class="eyebrow">Staff management</span>
        <h1>User Accounts</h1>

        <p>
            View the sample staff records supplied by the
            UserController static array.
        </p>
    </section>

    <section class="table-card">
        <div class="table-heading">
            <div>
                <h2>Staff directory</h2>
                <p>{{ count($users) }} user records</p>
            </div>

            <span class="record-badge">
                Static PHP Array
            </span>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Full Name</th>
                        <th>Role</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td>#{{ $user['id'] }}</td>

                            <td>
                                <strong>{{ $user['username'] }}</strong>
                            </td>

                            <td>{{ $user['full_name'] }}</td>
                            <td>{{ $user['role'] }}</td>

                            <td>
                                <span
                                    class="status status-{{ strtolower($user['status']) }}"
                                >
                                    {{ $user['status'] }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection