<?php

namespace App\Http\Controllers;

class UserController extends Controller
{
    public function index()
    {
        $users = [
            [
                'id' => 1,
                'username' => 'admin01',
                'full_name' => 'Enzo Gonzales',
                'role' => 'Administrator',
                'status' => 'Active',
            ],
            [
                'id' => 2,
                'username' => 'cashier01',
                'full_name' => 'Jennie Kim',
                'role' => 'Cashier',
                'status' => 'Active',
            ],
            [
                'id' => 3,
                'username' => 'cashier02',
                'full_name' => 'Lisa Manoban',
                'role' => 'Cashier',
                'status' => 'Active',
            ],
            [
                'id' => 4,
                'username' => 'manager01',
                'full_name' => 'Rose Batumbakal',
                'role' => 'Manager',
                'status' => 'Active',
            ],
            [
                'id' => 5,
                'username' => 'staff01',
                'full_name' => 'Jisoo Kim',
                'role' => 'Staff',
                'status' => 'Inactive',
            ],
        ];

        return view('users.index', [
            'title' => 'User Accounts',
            'users' => $users,
        ]);
    }
}