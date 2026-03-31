<?php

namespace App\Http\Controllers;

use App\ApiResponse;
use App\Http\Requests\ToolRequest;
use App\Models\Tool;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;

class ToolController extends Controller
{
    use ApiResponse,AuthorizesRequests, ValidatesRequests;

    public function index($lang = null){
        if (!$lang) {
            $lang = app()->getLocale() ?: 'en';
        }

        if (!in_array($lang, ['en', 'ar'])) {
            $lang = 'en';
        }

        app()->setLocale($lang);

        $tools = Tool::with('images')->get();

        foreach ($tools as $tool) {
            if ($tool->images()->exists()) {
                foreach ($tool->images as $image) {
                    $image->image = asset('storage/' . $image->image);
                }
            }

            $tool->title = $tool->title[$lang] ?? $tool->title['en'] ?? null;
        }

        return $this->success('Tools retrieved successfully', 200, $tools);
    }

    public function store(ToolRequest $request){
        $validated=$request->validated();
            $validated['title']=[
                'en'=>$validated['title_en'],
                'ar'=>$validated['title_ar']
            ];
            unset($validated['title_en']);
            unset($validated['title_ar']);
        $validated['user_id']=auth('api')->id();
        Tool::create($validated);
        return $this->success('Tool created successfully',201);
    }
    public function show($id){
        $tool=Tool::find($id);
        if(!$tool){
            return $this->error('Tool not found',404);
        }

        $lang = app()->getLocale() ?: 'en';
        if (!in_array($lang, ['en', 'ar'])) {
            $lang = 'en';
        }

        $tool->title = $tool->title[$lang] ?? $tool->title['en'] ?? null;

        return $this->success('Tool retrieved successfully',200,$tool);
    }
    public function destroy($id){
        $tool=Tool::find($id);
        if(!$tool){
            return $this->error('Tool not found',404);
        }
        $this->authorize('delete', $tool);
        $booking=$tool->bookings()->wherein('status',['pending','confirmed'])->where('end_date','>',now())->exists();
        if($booking){
            return $this->error('Tool cannot be deleted as it has active bookings',400);
        }
        $tool->delete();
        return $this->success('Tool deleted successfully',200);
    }
}

