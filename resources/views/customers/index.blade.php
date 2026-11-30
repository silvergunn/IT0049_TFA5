@extends('layouts.app')

@section('content')
    <section class="page-header">
        <span class="eyebrow">Customer management</span>
        <h1>Customer Accounts</h1>

        <p>
            View the sample customer records supplied by the
            CustomerController static array.
        </p>
    </section>

    <section class="table-card">
        <div class="table-heading">
            <div>
                <h2>Customer directory</h2>
                <p>{{ count($customers) }} customer records</p>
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
                        <th>Full Name</th>
                        <th>Email Address</th>
                        <th>Phone Number</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($customers as $customer)
                        <tr>
                            <td>#{{ $customer['id'] }}</td>

                            <td>
                                <strong>{{ $customer['full_name'] }}</strong>
                            </td>

                            <td>{{ $customer['email'] }}</td>
                            <td>{{ $customer['phone'] }}</td>

                            <td>
                                <span
                                    class="status status-{{ strtolower($customer['status']) }}"
                                >
                                    {{ $customer['status'] }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection