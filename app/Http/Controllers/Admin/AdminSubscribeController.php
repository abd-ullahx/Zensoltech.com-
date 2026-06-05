<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subscribe;

class AdminSubscribeController extends Controller
{
    //
     // Show all subscribers
    public function index()
    {
        $subscribers = Subscribe::latest()->paginate(10);

        return view('admin.subscribes', compact('subscribers'));
    }

    // Delete subscriber
    public function destroy($id)
    {
        $subscriber = Subscribe::findOrFail($id);
        $subscriber->delete();

         return redirect()->back()->with('success', 'Subscriber deleted successfully!');
      //  return back()->with('success', 'Subscriber deleted successfully!');
    }

}
