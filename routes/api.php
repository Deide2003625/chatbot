<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendClientCredentials;

Route::post('/create-client', function(Request $request){
    $validated = $request->validate([
        'email' => 'required|email|unique:clients,email',
        'password' => 'required|min:6',
        'business_name' => 'required|string',
        'plan' => 'required|string'
    ]);

    $clientId = \DB::table('clients')->insertGetId([
        'email' => $validated['email'],
        'password_hash' => base64_encode($validated['password']),
        'business_name' => $validated['business_name'],
        'plan' => $validated['plan'],
        'status' => 'active',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    // Envoyer l'email au client
    Mail::to($validated['email'])->send(new SendClientCredentials($validated['email'], $validated['password']));

    return response()->json([
        'success' => true,
        'client_id' => $clientId
    ]);
});
