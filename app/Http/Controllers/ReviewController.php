<?php

namespace App\Http\Controllers;

use App\ApiResponse;
use App\Http\Requests\ReviewRequest;
use App\Models\Review;
use Illuminate\Http\Request;

use function Symfony\Component\Translation\t;

class ReviewController extends Controller
{
    use ApiResponse;
    public function store(ReviewRequest $reviewRequest){
        $validated=$reviewRequest->validated();
        $validated['reviewer_id']=auth('api')->id();
        $review=Review::create($validated);
        return $this->success('Review created successfully',201,$review);
    }
    public function index(){
        $reviews=Review::where('reviewer_id', auth('api')->id())->with(['user','tool'])->get();
        return $this->success('Reviews retrieved successfully',200,$reviews);
    }
}
