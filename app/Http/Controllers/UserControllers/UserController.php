<?php

namespace App\Http\Controllers\UserControllers;
use App\Models\Reservation;
use App\Models\User;
use App\Models\Penalty;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class UserController extends Controller
{
    public function showReservations($id)
    {
        $user = User::findOrFail($id);
        $reservations = Reservation::where('customer_email', $user->email)->get(); 
        $penalties = Penalty::where('client_name', $user->name)->get(); 

        return view('admin.users.dossiers_clients', compact('user', 'reservations','penalties'));
    }
    public function show()
    {
        $users = User::all();
        return view('admin.users.users', compact('users'));
    }
    public function showProfile($id)
{
    $user = User::find($id);
    return view('admin.profile.user_profile', compact('user'));
}

public function profileclient($id)
{
    $user = User::find($id);
    return view('client.monprofile.client_profile', compact('user'));
}
   
   
    // public function new_user()
    // {
    //     $users = User::where('status', 'Off')->get();
    //     return view('admin.users.users_new', compact('users'));
    // }

    // public function edit($id)
    // {
    //     $users = User::findOrFail($id);

    //     if ($users) {
    //         return view('admin.users.Update-users', compact('users'));
    //     } else {
    //         return redirect()->route('users')->with('not_found', 'This Not Found 404 ^+^');
    //     }
    // }

    // public function update(Request $request)
    // {
    //     $this->validate($request, [
    //         'name' => ['required', 'max:50'],
    //         'phone' => ['required'],
    //         'address' => ['required'],
    //         'role_as' => ['required'],
    //         'status' => ['required'],
    //     ]);

    //     $user = User::find($request->input('user_id'));

    //     if (!$user) {
    //         return view('users')->with('not_found', 'This Not Found 404 ^+^');
    //     } else {
    //         $user->name = $request->input('name');
    //         $user->phone = $request->input('phone');
    //         $user->role_as = $request->input('role_as');
    //         $user->address = $request->input('address');
    //         $user->status = $request->input('status');

    //         $user->save();

    //         return redirect('users')->with('user_mod', 'User Updated Successfully ^+^');
    //     }
    // }
    public function editpro($id)
    {
        $users = User::findOrFail($id);

        if ($users) {
            return view('admin.profile.update-profile', compact('users'));
        } else {
            return redirect('user-profile')->with('not_found', 'This Not Found 404 ^+^');
        }
    }

    public function updatepro(Request $request)
    {
        $this->validate($request, [
            'name' => ['required', 'max:50'],
            'email' => ['required'],
            'phone' => ['required'],
            'address' => ['required'],
          
        ]);

        $users = User::find($request->input('user_id'));

        if (!$users) {
            return view('admin.profile.user_profile')->with('not_found', 'This Not Found 404 ^+^');
        } else {
            $users->name = $request->input('name');
            $users->email = $request->input('email');
            $users->phone = $request->input('phone');
            $users->address = $request->input('address');
           

            $users->save();

            return redirect()->route('user.profile', ['id' => $users->id])->with('user_mod', 'Profie Updated Successfully ^+^');
        }
    }


    public function editclient($id)
    {
        $users = User::findOrFail($id);

        if ($users) {
            return view('client.monprofile.update-profile-client', compact('users'));
        } else {
            return redirect()->route('client.edit')->with('not_found', 'This Not Found 404 ^+^');
        }
    }

    public function updateclient(Request $request,$id)
    {
        $this->validate($request, [
            'name' => ['required', 'max:50'],
            'email' => ['required'],
            'phone' => ['required'],
            'address' => ['required'],
          
        ]);

        $users = User::find($request->input('user_id'));

        if (!$users) {
            return view('client.monprofile.client_profile')->with('not_found', 'This Not Found 404 ^+^');
        } else {
            $users->name = $request->input('name');
            $users->email = $request->input('email');
            $users->phone = $request->input('phone');
            $users->address = $request->input('address');
           

            $users->save();

            return redirect()->route('client.profile', ['id' => $users->id])->with('user_mod', 'Profile Updated Successfully ^+^');
        }
    }
    public function delete(Request $request)
    {
        $user = User::find($request->input('user_id'));

        if (!$user) {
            return back();
        } else {
            $user->delete();
            return redirect('users')->with('user_destroy', 'User Deleted Successfully ^+^');
        }
    }
}
