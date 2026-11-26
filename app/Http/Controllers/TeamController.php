<?php

namespace App\Http\Controllers;

use App\Models\TeamMember;
use Illuminate\Contracts\View\View;

class TeamController extends Controller
{
    public function index(): View
    {
        $members = TeamMember::active()
            ->with('department')
            ->get();

        return view('public.team', compact('members'));
    }
}
