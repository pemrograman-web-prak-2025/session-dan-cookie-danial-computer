<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wishlist;
use App\Models\Feedback;
use App\Models\Transaction;

class UserController extends Controller
{
public function dashboard() {
    return view('dashboard');
}
// --- Transaksi ---
public function viewTransactions() {
    $transactions = auth()->user()->transactions()->orderBy('date', 'desc')->get();
    return view('user.transactions', compact('transactions'));
}

public function addTransaction(Request $request) {
    $request->validate([
        'type' => 'required|in:income,expense',
        'amount' => 'required|numeric',
        'description' => 'required|string',
        'category' => 'nullable|string',
        'date' => 'required|date',
    ]);

    auth()->user()->transactions()->create($request->all());
    return back()->with('success', 'Transaksi berhasil ditambahkan!');
}

public function deleteTransaction($id) {
    $transaction = auth()->user()->transactions()->findOrFail($id);
    $transaction->delete();
    return back()->with('success', 'Transaksi berhasil dihapus!');
}

// --- Wishlist ---
public function viewWishlists() {
    $wishlists = auth()->user()->wishlists()->orderBy('created_at','desc')->get();
    return view('user.wishlists', compact('wishlists'));
}

public function addWishlist(Request $request) {
    $request->validate([
        'item_name'=>'required|string',
        'estimated_cost'=>'required|numeric',
    ]);
    auth()->user()->wishlists()->create($request->all());
    return back()->with('success','Wishlist ditambahkan!');
}

public function updateWishlist(Request $request, $id) {
    $wishlist = auth()->user()->wishlists()->findOrFail($id);
    $wishlist->update(['achieved' => $request->achieved ?? 0]);
    return back()->with('success','Wishlist diperbarui!');
}

public function deleteWishlist($id) {
    $wishlist = auth()->user()->wishlists()->findOrFail($id);
    $wishlist->delete();
    return back()->with('success','Wishlist dihapus!');
}

// --- Feedback ---
public function viewFeedbacks() {
    $feedbacks = auth()->user()->feedbacks()->orderBy('created_at','desc')->get();
    return view('user.feedbacks', compact('feedbacks'));
}

public function sendFeedback(Request $request) {
    $request->validate(['message'=>'required|string']);
    auth()->user()->feedbacks()->create($request->all());
    return back()->with('success','Feedback terkirim!');
}

public function deleteFeedback($id) {
    $feedback = auth()->user()->feedbacks()->findOrFail($id);
    $feedback->delete();
    return back()->with('success','Feedback dihapus!');
}

}
