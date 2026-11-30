<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class MemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $members = Member::latest()->get();

        return view('members.index', compact('members'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('members.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rules = [];
        $data = [];

        if (Schema::hasColumn('members', 'name')) {
            $rules['name'] = ['required', 'string', 'max:255'];
            $data['name'] = $request->input('name');
        } elseif (Schema::hasColumn('members', 'nama')) {
            $rules['nama'] = ['required', 'string', 'max:255'];
            $data['nama'] = $request->input('nama');
        }

        if (Schema::hasColumn('members', 'email')) {
            $rules['email'] = ['nullable', 'email', 'max:255'];
            $data['email'] = $request->input('email');
        }

        if (Schema::hasColumn('members', 'phone')) {
            $rules['phone'] = ['nullable', 'string', 'max:50'];
            $data['phone'] = $request->input('phone');
        } elseif (Schema::hasColumn('members', 'no_hp')) {
            $rules['no_hp'] = ['nullable', 'string', 'max:50'];
            $data['no_hp'] = $request->input('no_hp');
        } elseif (Schema::hasColumn('members', 'telepon')) {
            $rules['telepon'] = ['nullable', 'string', 'max:50'];
            $data['telepon'] = $request->input('telepon');
        }

        if (Schema::hasColumn('members', 'address')) {
            $rules['address'] = ['nullable', 'string'];
            $data['address'] = $request->input('address');
        }

        if (Schema::hasColumn('members', 'member_code')) {
            $lastId = (Member::max('id') ?? 0) + 1;
            $memberCode = 'MBR-' . str_pad($lastId, 4, '0', STR_PAD_LEFT);

            while (Member::where('member_code', $memberCode)->exists()) {
                $lastId++;
                $memberCode = 'MBR-' . str_pad($lastId, 4, '0', STR_PAD_LEFT);
            }

            $data['member_code'] = $memberCode;
        }

        $request->validate($rules);

        Member::create($data);

        return redirect()
            ->route('members.index')
            ->with('success', 'Data member berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Member $member)
    {
        return view('members.show', compact('member'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Member $member)
    {
        $rules = [];
        $data = [];

        if (Schema::hasColumn('members', 'name')) {
            $rules['name'] = ['required', 'string', 'max:255'];
            $data['name'] = $request->input('name');
        } elseif (Schema::hasColumn('members', 'nama')) {
            $rules['nama'] = ['required', 'string', 'max:255'];
            $data['nama'] = $request->input('nama');
        }

        if (Schema::hasColumn('members', 'email')) {
            $rules['email'] = ['nullable', 'email', 'max:255'];
            $data['email'] = $request->input('email');
        }

        if (Schema::hasColumn('members', 'phone')) {
            $rules['phone'] = ['nullable', 'string', 'max:50'];
            $data['phone'] = $request->input('phone');
        } elseif (Schema::hasColumn('members', 'no_hp')) {
            $rules['no_hp'] = ['nullable', 'string', 'max:50'];
            $data['no_hp'] = $request->input('no_hp');
        } elseif (Schema::hasColumn('members', 'telepon')) {
            $rules['telepon'] = ['nullable', 'string', 'max:50'];
            $data['telepon'] = $request->input('telepon');
        }

        if (Schema::hasColumn('members', 'address')) {
            $rules['address'] = ['nullable', 'string'];
            $data['address'] = $request->input('address');
        }

        $request->validate($rules);

        $member->update($data);

        return redirect()
            ->route('members.index')
            ->with('success', 'Data member berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Member $member)
    {
        $member->delete();

        return redirect()
            ->route('members.index')
            ->with('success', 'Data member berhasil dihapus.');
    }
}