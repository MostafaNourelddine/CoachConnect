<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        // Base query with optional search on review content or user name
        $baseQuery = Review::with('user')->orderBy('created_at', 'desc');
        if ($search) {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('content', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($query) use ($search) {
                        $query->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Unverified reviews only
        $unverifiedReviews = (clone $baseQuery)->where('is_verified', false)->get();

        // Verified reviews only
        $verifiedReviews = (clone $baseQuery)->where('is_verified', true)->get();

        $totalReviewsCount    = $unverifiedReviews->count();
        $verifiedReviewsCount = $verifiedReviews->count();

        return view('admin.review.list', compact(
            'unverifiedReviews',
            'verifiedReviews',
            'totalReviewsCount',
            'verifiedReviewsCount',
            'search'
        ));
    }

    public function toggleVerify($id)
    {
        $review              = Review::findOrFail($id);
        $review->is_verified = ! $review->is_verified;
        $review->save();

        return redirect()->back()->with('success', 'Review verification status updated.');
    }
    public function destroy($id)
    {

        $review = Review::findOrFail($id);
        $review->delete();

        return redirect()->back()->with('success', 'Review deleted successfully.');
    }

}
