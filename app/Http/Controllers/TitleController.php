<?php

namespace App\Http\Controllers;

use App\Events\userRegistered;
use App\Interfaces\TittleInterface;
use App\Jobs\processMessage;
use Illuminate\Http\Request;
use App\Models\Title;
use App\Models\File;
use App\Models\TrainingAssessment;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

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

    public function __construct(protected TittleInterface $titleService) {}
    public function viewForm()
    {
        return view('form.create', [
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

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $token = $user->createToken('bik')->plainTextToken;

        return response()->json([
            'message' => 'User registered successfully',
            'user' => $user,
            'access_token' => $token,
        ], 201);
    }

    public function login(Request $request)
    {
        // return $request;
        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'message' => 'Invalid credentials'
            ], 401);
        }

        $user = Auth::user();

        $token = $user->createToken('bik')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logged out successfully'
        ]);
    }

    public function taskStore(Request $request)
    {
        // return $request;

        $validated = $request->validate([
            "title" => "required|string",
            "description" => "required|string",
            "status" => "nullable"
        ]);

        $taskData = TrainingAssessment::create([
            'title'       => $validated["title"],
            'description' => $validated["description"],
            'status'      => $validated["xyz"],
        ]);
        return response()->json([
            'success' => true,
            'message' => 'Task created successfully.',
            'data'    => $taskData
        ]);
    }

    public function taskGet()
    {
        try {
            $data = TrainingAssessment::paginate(1);
            return $data;
            return response()->json([
                'success' => true,
                'message' => "Task Fetched successfully.",
                'data' => $data
            ]);
        } catch (Exception $e) {
            Log::error("failed to fetch", [$e->getMessage()]);
        }
    }
    public function taskDelete($id)
    {
        TrainingAssessment::destroy($id);
        return response()->json([
            'success' => true,
            'message' => "Task delete successfully.",
        ]);
    }

    public function taskUpdate(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                "title" => "required|string",
                "description" => "required|string",
                "status" => "required"
            ]);

            $taskId = TrainingAssessment::find($id);
            $taskUpdateData = $taskId->update([
                'title'       => $validated["title"],
                'description' => $validated["description"],
                'status'      => $validated["status"],
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Task update successfully.',
                'data'    => $taskUpdateData

            ]);
        } catch (Exception $e) {
            Log::error('failed to updated data', [$e->getMessage()]);
        }
    }

    public function getProcessMessage(){
        $hii = 'Bikram';
        // echo $hii;
        // processMessage::dispatch($hii);

        // dispatch(new processMessage($hii));
        event(new userRegistered($hii));
        
        
    }
}
