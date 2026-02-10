<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\User;
use App\Models\Pesan;
use App\Models\Service;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    function index()
    {
        $data = [
            'pesan' => Pesan::Count(),
            'blog' => Blog::Count(),
            'service' => Service::Count(),
            'user' => User::Count(),
            'content' => 'admin.dashboard.index'
        ];
        return view('admin.layouts.wrapper', $data);
    }
}
