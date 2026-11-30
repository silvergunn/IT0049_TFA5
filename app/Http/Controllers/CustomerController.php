<?php

namespace App\Http\Controllers;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = [
            [
                'id' => 1,
                'full_name' => 'Kyle Paglas',
                'email' => 'kyle.paglas@example.com',
                'phone' => '0919 991 0101',
                'status' => 'Active',
            ],
            [
                'id' => 2,
                'full_name' => 'Drazen Paglas',
                'email' => 'drazen.paglas@example.com',
                'phone' => '0967 676 7667',
                'status' => 'Active',
            ],
            [
                'id' => 3,
                'full_name' => 'Miles Paglas',
                'email' => 'miles.paglas@example.com',
                'phone' => '0919 232 3233',
                'status' => 'Active',
            ],
            [
                'id' => 4,
                'full_name' => 'Prince Ahmed',
                'email' => 'prince.ahmed@example.com',
                'phone' => '0923 213 2100',
                'status' => 'Inactive',
            ],
            [
                'id' => 5,
                'full_name' => 'Paul Pingol',
                'email' => 'paul.pingol@example.com',
                'phone' => '0921 212 1121',
                'status' => 'Active',
            ],
        ];

        return view('customers.index', [
            'title' => 'Customer Accounts',
            'customers' => $customers,
        ]);
    }
}