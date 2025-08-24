<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\News;
use Illuminate\Foundation\Validation\ValidatesRequests;

class NewsController extends Controller
{
    use ValidatesRequests;

    public function index()
    {
        $news = News::all();
        return view("news.index",compact("news"));
    }

    public function create()
    {
        return view("news.create");
    }

    public function save(Request $parametr)
    {
        $parametr->validate([
            "title" => "required|string|max:100",
            "description" => "required",
            "image" => "nullable|image|max:2048"
        ]);

        $news = new News();
        $news->title = $parametr->title;
        $news->description = $parametr->description;

        if($parametr->hasFile("image"))
        {
            $path = $parametr->file("image")->store("public/images");
            $news->image = $path;
        }

        $news->save();

        return redirect()->route("news.index")->
            with("Xeberler elave edildi");
    }

    public function edit($id)
    {
        $x = News::find($id);
        return view("news.edit",compact("x"));
    }

    public function update(Request $request,$id)
    {
        $parametr = News::find($id);
        $request->validate([
            "title" => "required|string|max:100",
            "description" => "required",
            "image" => "nullable|image|max:2048"
        ]);

        $parametr->title = $request->title;
        $parametr->description = $request->description;
        if($request->hasFile("image")){
            $parametr->image = $request->file("image")->store("public/images");
        }
        $parametr->save();
        return redirect()->route("news.index")->with("Redakte edildi");
    }

    public function delete($id)
    {
        News::destroy($id);
        return redirect()->route("news.index")->with("Xeber silindi");
    }
}
