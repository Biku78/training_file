<?php

namespace App\Http\Controllers;

use App\Interfaces\TittleInterface;
use Illuminate\Http\Request;
use App\Models\Title;
use App\Models\File;
use Illuminate\Support\Facades\Storage;

class TitleController extends Controller
{
    public function index()
    {

        $titles = Title::with('files')->get();
        return view('index', compact('titles'));
    }


    public function submit(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'file.*' => 'required|mimes:jpg,png,pdf|max:2048',
        ]);


        $title = Title::create(['title' => $request->title]);


        if ($request->hasFile('file')) {
            foreach ($request->file('file') as $file) {
                $filePath = $file->store('uploads', 'public');

                File::create([
                    'title_id' => $title->id,
                    'file_path' => $filePath,
                ]);
            }
        }

        return redirect()->back();
    }


    public function view($id)
    {
        $title = Title::with('files')->find($id);
        return view('view', compact('title'));
    }


    public function edit($id)
    {
        $title = Title::with('files')->where('id', $id)->first();
        return view('edit', compact('title'));
    }



    function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:50',
            'file.*' => 'required |mimes:jpg,png,pdf|max:2048',
        ]);
        $title = Title::find($id);
        $title->update(['title' => $request->title]);

        if ($request->delete_files) {
            $fileIds = explode(',', $request->delete_files);
            foreach ($fileIds as $fileId) {
                $file = File::find($fileId);
                if ($file) {
                    Storage::disk('public')->delete($file->file_path);
                    $file->delete();
                }
            }
        }

        // if ($request->has('delete_files')) {
        //         File::whereIn('id', $request->delete_files)->where('title_id', $id)->delete();
        //     }


        if ($request->hasFile('file')) {
            foreach ($request->file('file') as $file) {
                $filePath = $file->store('uploads', 'public');
                File::create([
                    'title_id' => $title->id,
                    'file_path' => $filePath,
                ]);
            }
        }

        return redirect()->route('index');
    }


    // function delete($id)
    // {
    //     $file = File::find($id);
    //        // Delete file from storage
    //        if (!empty($file)) {
    //         Storage::disk('public')->delete($file->file_path);
    //         // Delete file from database
    //         if ($file->delete()) {
    //             return redirect()->back()->with("file deleted successfully");
    //         } else {
    //             return redirect()->back()->with("Unable to delete file");
    //         }
    //     } else {
    //         return redirect()->back()->with("File Not Found");
    //     }

    //     return redirect()->back()->with("File Not Found");

    // }

    function destroy($id)
    {
        Title::destroy($id);
        return redirect()->back()->with(" deleted successfully");
    }






    //     $files = $request->file('file');
    //     $filePaths = [];
    //     foreach ($files as $file) {
    //         $filePath = $file->store('upload', 'public');
    //         $filePaths[] = $filePath;
    //     }
    //     file::create([
    //         'title' => $request->title,
    //         'file_path' => $filePaths[0],
    //     ]);

    //     return response()->json(['message' => 'Done']);
    //     }

    public function __construct(protected TittleInterface $titleService) {

    }
    public function viewForm()
    {
        return view('form.create',[
            'records' => $this->titleService->getAll()
        ]);
    }

    public function storedata(Request $request)
    {
        $this->titleService->store([
            'unique_id'      => $this->titleService->generateUniqueId(),
            'name'           => $request->name,
            'age'            => $request->age,
            'dob'            => $request->dob,
            'email'          => $request->email,
            'mobile'         => $request->mobile,
            'married_status' => $request->married_status ?? null,
        ]);

        return redirect()->route('fromdata');
    }
}
