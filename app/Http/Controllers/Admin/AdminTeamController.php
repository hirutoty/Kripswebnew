<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminTeamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teamMembers = \App\Models\TeamMember::all();
        return view('admin.team.index', compact('teamMembers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.team.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'position' => 'required',
            'profile_picture' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'profile_picture_2' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $input = $request->all();

        if ($image = $request->file('profile_picture')) {
            $destinationPath = 'storage/images/';
            $profileImageName = date('YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move($destinationPath, $profileImageName);
            $input['profile_picture'] = 'images/' . $profileImageName;
        }

        if ($image2 = $request->file('profile_picture_2')) {
            $destinationPath = 'storage/images/';
            $profileImageName2 = date('YmdHis') . "_2." . $image2->getClientOriginalExtension();
            $image2->move($destinationPath, $profileImageName2);
            $input['profile_picture_2'] = 'images/' . $profileImageName2;
        }

        \App\Models\TeamMember::create($input);

        return redirect()->route('admin.team.index')
                        ->with('success','Team member created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $member = \App\Models\TeamMember::find($id);
        return view('admin.team.show', compact('member'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $member = \App\Models\TeamMember::find($id);
        return view('admin.team.edit', compact('member'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required',
            'position' => 'required',
            'profile_picture' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'profile_picture_2' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $input = $request->all();
        $member = \App\Models\TeamMember::find($id);

        if ($image = $request->file('profile_picture')) {
            $destinationPath = 'storage/images/';
            $profileImageName = uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move($destinationPath, $profileImageName);
            $input['profile_picture'] = 'images/' . $profileImageName;
        } else {
            unset($input['profile_picture']);
        }

        if ($image2 = $request->file('profile_picture_2')) {
            $destinationPath = 'storage/images/';
            $profileImageName2 = uniqid() . '_2.' . $image2->getClientOriginalExtension();
            $image2->move($destinationPath, $profileImageName2);
            $input['profile_picture_2'] = 'images/' . $profileImageName2;
        } else {
            unset($input['profile_picture_2']);
        }

        $member->update($input);

        return redirect()->route('admin.team.index')
                        ->with('success','Team member updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        \App\Models\TeamMember::find($id)->delete();

        return redirect()->route('admin.team.index')
                        ->with('success','Team member deleted successfully');
    }
}