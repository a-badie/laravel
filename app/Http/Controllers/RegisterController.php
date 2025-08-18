<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Data;
use App\Http\Requests\RegisterRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class RegisterController extends Controller
{
    public function registerCheck(RegisterRequest  $request){
        $validated = $request->validated();

        $user = Data::create([
        'name'     => $validated['name'],
        'email'    => $validated['email'],
        'password' => Hash::make($validated['password']),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'User registered successfully',
            'data' => $user
        ], 201);
    }

    public function update(RegisterRequest  $request ,$id){
        $UpdateData = $request->validated();
        $UpdateData['password']=hash::make($UpdateData['password']);
        $DataId = Data::findOrFail($id);
        $DataId->update($UpdateData);
        return response()->json([
            'status' => 'success',
            'message' => 'تم تحديث البيانات بنجاح',
            'data' => $DataId
        ], 200);
    }

    public function destroy($id){
        $DataId = Data::findOrFail($id);
        $DataId->delete();
        return response()->json([
            'status' => 'success',
            'message' => 'تم حذف البيانات بنجاح',
            'data' => $DataId
        ], 200);
    }
}
