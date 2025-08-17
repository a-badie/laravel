<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Data;

class RegisterController extends Controller
{
    public function registerShow(){
        return view("register");
    }

    public function registerCheck(Request $request){
        $dataRegister=$request->all();
        $name=$dataRegister['name'];
        $email=$dataRegister['email'];
        $password=$dataRegister['password'];

        if(!$name || !$email || !$password){
            return response()->json([
            'status' => 'error',
            'message' => 'data not complete'
            ]);
        }

        if(strlen($password)<8){
            return response()->json([
            'status' => 'error',
            'message' => 'password weak'
            ]);
        }

        if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
            return response()->json([
            'status' => 'error',
            'message' => 'email not correct'
            ]);
        }

        $hashd=password_hash($password,PASSWORD_DEFAULT);

        $data=new Data;

        $data->name=$name;
        $data->email=$email;
        $data->password=$hashd;

        $data->save();

        $alldata=Data::all();
        return view("showdata",['arrayOfData'=>$alldata]);
    }

    public function edit(Data $id){
        return view('edit',['dataID'=>$id]);
    }

    public function update($id){
        $data = request()->all();
        $singleData = Data::find($id);
        $singleData->name = $data['name'];
        $singleData->email = $data['email'];
        $passBeforehashd=$data['password'];
        $passAfterhashd=password_hash($passBeforehashd,PASSWORD_DEFAULT);
        $singleData->password = $passAfterhashd;
        $singleData->save();
        $alldata=Data::all();
        return view("showdata",['arrayOfData'=>$alldata]);
    }

    public function destroy($id){
        $singleData = Data::find($id);
        $singleData->delete();
        $alldata=Data::all();
        return view("showdata",['arrayOfData'=>$alldata]);
    }

}
