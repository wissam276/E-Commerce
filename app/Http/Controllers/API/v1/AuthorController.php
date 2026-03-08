<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\Mime\Email;

class AuthorController extends Controller
{
    /**
     * عرض بيانات مستخدم بناءً على المعرف أو اسم المستخدم.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */


    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string',
            'password' => 'required|string',
        ]);



        $users = json_decode(
            file_get_contents(storage_path('app/users.json')),
            true
        );


        foreach ($users as $user) {
            if (
                $user['email'] === $request->email &&
                $user['password'] === $request->password
            ) {
                $token = base64_encode($user['email'] . '|' . time());

                return response()->json([
                    'message' => 'Login successful',
                    'token' => $token
                ]);
            }
        }


        if (!file_exists(storage_path('app/users.json'))) {
            return response()->json(['message' => 'Users file not found'], 500);
        }

        return response()->json([
            'message' => "invlid credintials ",
        ], 401);
    }








    public function show(Request $request)
    {

        if (!$request->has('list') || empty($request->username)) {
            return response()->json([
                'status' => 'error',
                'message' => 'اسم المستخدم مطلوب',
                'data' => null
            ], 400);
        }

        $username = $request->username;

        $user = User::where('username', $username)->first();

        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'المستخدم غير موجود',
                'data' => null
            ], 404);
        }


        return response()->json([
            'status' => 'success',
            'message' => 'تم العثور على المستخدم',
            'data' => [
                'id' => $user->id,
                'username' => $user->username,
                'email' => $user->email,
                'created_at' => $user->created_at,
                'updated_at' => $user->updated_at
            ]
        ], 200);
    }
}
