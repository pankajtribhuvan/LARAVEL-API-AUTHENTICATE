<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Registration;


class RegistrationController extends Controller
{

    public function index(){
        $registrations = Registration::all();
        return $registrations;
    }

    // app/Http/Controllers/RegistrationController.php

public function store(Request $request)
{
    // 1. Validate incoming request
    $request->validate([
        'name' => 'required|string|max:255',
        'mobile' => 'required|string|max:15',
        'email' => 'required|email|unique:registrations,email',
        'password' => 'required|string|min:6',
    ]);

    // 2. Create new registration
    $registration = Registration::create([
        'name' => $request->name,
        'mobile' => $request->mobile,
        'email' => $request->email,
        'password' => bcrypt($request->password), // hash the password
    ]);

    // 3. Return JSON response
    return response()->json([
        'message' => 'Registration successful!',
        'data' => $registration
    ], 201);
}

public function destroy($id)
{
    // Find the record by ID
    $registration = Registration::find($id);

    // If record not found, return 404
    if (!$registration) {
        return response()->json([
            'message' => 'Registration not found'
        ], 404);
    }

    // Delete the record
    $registration->delete();

    // Return success response
    return response()->json([
        'message' => 'Registration deleted successfully'
    ], 200);
}

public function update(Request $request, $id)
{
    // 1. Find the record by ID
    $registration = Registration::find($id);

    if (!$registration) {
        return response()->json([
            'message' => 'Registration not found'
        ], 404);
    }

    // 2. Validate input (all fields optional for update)
    $request->validate([
        'name' => 'sometimes|required|string|max:255',
        'mobile' => 'sometimes|required|string|max:15',
        'email' => 'sometimes|required|email|unique:registrations,email,' . $id,
        'password' => 'sometimes|required|string|min:6',
    ]);

    // 3. Update the fields
    if ($request->has('name')) {
        $registration->name = $request->name;
    }
    if ($request->has('mobile')) {
        $registration->mobile = $request->mobile;
    }
    if ($request->has('email')) {
        $registration->email = $request->email;
    }
    if ($request->has('password')) {
        $registration->password = bcrypt($request->password); // hash password
    }

    $registration->save();

    // 4. Return success response
    return response()->json([
        'message' => 'Registration updated successfully',
        'data' => $registration
    ], 200);
}

    public function show($id)
{
    // Find the record by ID
    $registration = Registration::find($id);

    // If not found, return 404
    if (!$registration) {
        return response()->json([
            'message' => 'Registration not found'
        ], 404);
    }

    // Return the record
    return response()->json($registration, 200);
}


}
