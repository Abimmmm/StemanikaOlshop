<?php

namespace App\Http\Controllers;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class RatingController extends Controller
{
    public function store(Request $request)
    {
        //validate form
        $this->validate($request, [
            'user_id' => 'required',
            'product_id' => 'required',
            'stars'     => 'required|numeric|min:1',
        ]);

        Rating::create([
            'user_id' => $request->user_id,
            'product_id' => $request->product_id,
            'stars' => $request->stars,
            'review' => $request->review,
        ]);

        //redirect to index
        return redirect($request->url)->with('message', 'Data Berhasil Disimpan!');
    }

    public function update(Request $request, Rating $rating) {

        $this->validate($request, [
            'user_id' => 'required',
            'product_id' => 'required',
            'stars'     => 'required|numeric|min:1',
        ]);

        $rating::where('rating_id', $request->rating_id)->update([
            'user_id' => $request->user_id,
            'product_id' => $request->product_id,
            'stars' => $request->stars,
            'review' => $request->reviewedit,
        ]);

        return redirect($request->url)->with('message', 'Update berhasil');
    }

    public function destroy(Rating $rating, Request $request) {
        // Hapus image lama

        $del = $rating::where('rating_id',$request->rating_id);
        $del->delete();
        return redirect($request->url)->with('message', 'Data berhasil dihapus');
    }
}
