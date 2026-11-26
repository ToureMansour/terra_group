<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TeamMemberRequest;
use App\Models\Department;
use App\Models\TeamMember;
use App\Services\MediaService;

class TeamMemberController extends Controller
{
    public function __construct(private MediaService $media) {}

    public function index()
    {
        return view('admin.members.index', [
            'members' => TeamMember::with('department')->orderBy('sort_order')->paginate(15),
        ]);
    }

    public function create()
    {
        return view('admin.members.form', [
            'member' => new TeamMember,
            'departments' => Department::orderBy('sort_order')->get(),
        ]);
    }

    public function store(TeamMemberRequest $request)
    {
        $data = $request->validated();
        unset($data['photo']);

        if ($request->hasFile('photo')) {
            $data['photo'] = $this->media->store($request->file('photo'), 'team', $request->user()->id)->path;
        }

        TeamMember::create($data);

        return redirect()->route('admin.members.index')->with('success', __('admin.flash.created'));
    }

    public function edit(TeamMember $member)
    {
        return view('admin.members.form', [
            'member' => $member,
            'departments' => Department::orderBy('sort_order')->get(),
        ]);
    }

    public function update(TeamMemberRequest $request, TeamMember $member)
    {
        $data = $request->validated();
        unset($data['photo']);

        if ($request->hasFile('photo')) {
            $data['photo'] = $this->media->store($request->file('photo'), 'team', $request->user()->id)->path;
        }

        $previousPhoto = $member->photo;
        $member->update($data);

        if ($previousPhoto !== $member->photo) {
            $this->media->deletePathIfUnused($previousPhoto);
        }

        return redirect()->route('admin.members.index')->with('success', __('admin.flash.updated'));
    }

    public function destroy(TeamMember $member)
    {
        $photo = $member->photo;
        $member->delete();
        $this->media->deletePathIfUnused($photo);

        return redirect()->route('admin.members.index')->with('success', __('admin.flash.deleted'));
    }
}
