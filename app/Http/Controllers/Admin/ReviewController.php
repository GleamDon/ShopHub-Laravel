<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $query = Review::with(['user', 'product']);

        if ($request->has('status')) {
            $query->where('is_approved', $request->status === 'approved');
        }

        if ($request->has('rating')) {
            $query->where('rating', $request->rating);
        }

        $reviews = $query->latest()->paginate(20);

        return view('admin.reviews.index', compact('reviews'));
    }

    public function approve($id)
    {
        $review = Review::findOrFail($id);
        $review->approve();

        ActivityLog::log('approved_review', $review);

        return redirect()->back()->with('success', 'Review approved successfully!');
    }

    public function disapprove($id)
    {
        $review = Review::findOrFail($id);
        $review->disapprove();

        ActivityLog::log('disapproved_review', $review);

        return redirect()->back()->with('success', 'Review disapproved successfully!');
    }

    public function destroy($id)
    {
        $review = Review::findOrFail($id);
        ActivityLog::log('deleted_review', $review);
        $review->delete();

        return redirect()->back()->with('success', 'Review deleted successfully!');
    }
}
