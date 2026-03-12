<?php

namespace App\Http\Controllers;

use App\Models\EmailList;
use App\Models\Subscriber;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SubscriberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(EmailList $emailList)
    {
        $search = request()->search;

        $withTrashed  = request()->get('withTrashed', false);

        return view('subscribers.index', [
            'emailList' => $emailList,
            'subscribers' => $emailList
                ->subscribers()
                ->when($withTrashed, fn(Builder $query) => $query->withTrashed())
                ->when($search, fn(Builder $query) =>
                $query->where(
                    fn($q) => $q
                        ->whereLike('name', "%$search%")
                        ->orWhereLike('email', "%$search%")
                ))
                ->paginate()
                ->appends(compact('search', 'withTrashed')),
            'search' => $search,
            'withTrashed' => $withTrashed
        ]);
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create(EmailList $emailList)
    {
        return view('subscribers.create', compact('emailList'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, EmailList $emailList)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('subscribers')->where('email_list_id', $emailList->id)]
        ]);

        $emailList->subscribers()->create($data);

        return to_route('subscribers.index', ['emailList' => $emailList])->with('message', __('Subscriber successfully created!'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Subscriber $subscriber)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Subscriber $subscriber)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Subscriber $subscriber)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(mixed $list, Subscriber $subscriber)
    {
        $subscriber->delete();

        return back()->with('message', __('Susbscriber deleted from the list'));
    }
}
