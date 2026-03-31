<?php

namespace App\Http\Controllers;

use App\ApiResponse;
use App\Http\Requests\ToolImageRequest;
use App\Models\ToolImage;


class ToolImagesController extends Controller
{
    use ApiResponse;
    public function store(ToolImageRequest $request,$id){
        $validated=$request->validated();
        $path=$request->file('image')->store('tool_images','public');
        $toolImage=ToolImage::create([
            'tool_id'=>$id,
            'image'=>$path
        ]);
        return $this->success('Tool image uploaded successfully',201,$toolImage);
    }
}
