<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Inscription (Student uniquement)
     */
    public function register(Request $request)
    {
        $request->validate([
            'fullname'       => 'required|string|max:255',
            'email'          => 'required|email|unique:users,email',
            'password'       => 'required|string|min:6|confirmed',
            'institution_id' => 'required|exists:institutions,id',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        DB::beginTransaction();

        try {

            // Upload de l'image
            $imageName = null;

            if ($request->hasFile('image')) {
                $imageName = time() . '_' . $request->image->getClientOriginalName();
                $request->image->storeAs('students', $imageName, 'public');
            }

            // Création du compte
            $user = User::create([
                'fullname' => $request->fullname,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'image'    => $imageName,
            ]);

            // Attribution du rôle student
            $role = Role::where('name', 'student')->first();

            if (!$role) {
                DB::rollBack();

                return response()->json([
                    'success' => false,
                    'message' => 'Le rôle student est introuvable.'
                ], 500);
            }

            $user->roles()->attach($role->id);

            // Création du profil étudiant
            Student::create([
                'user_id'        => $user->id,
                'institution_id' => $request->institution_id,
                'full_name'      => $request->fullname,
                'image'          => $imageName,
            ]);

            // Création du token
            $token = $user->createToken('auth_token')->plainTextToken;

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Compte créé avec succès.',
                'user' => [
                    'id'       => $user->id,
                    'fullname' => $user->fullname,
                    'email'    => $user->email,
                    'image'    => $user->image,
                    'role'     => 'student'
                ],
                'token'      => $token,
                'token_type' => 'Bearer',
            ], 201);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Connexion (Admin + Student)
     */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        if (!Auth::attempt([
            'email' => $request->email,
            'password' => $request->password
        ])) {

            return response()->json([
                'success' => false,
                'message' => 'Email ou mot de passe incorrect.'
            ], 401);
        }

        $user = User::with('roles')->where('email', $request->email)->first();

        // Supprimer les anciens tokens
        $user->tokens()->delete();

        // Nouveau token
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Connexion réussie.',
            'user' => [
                'id'       => $user->id,
                'fullname' => $user->fullname,
                'email'    => $user->email,
                'image'    => $user->image,
                'role'     => $user->roles->first()?->name,
            ],
            'token'      => $token,
            'token_type' => 'Bearer',
        ]);
    }

    /**
     * Profil utilisateur connecté
     */
    public function me()
    {
        $user = Auth::user()->load('roles');

        return response()->json([
            'success' => true,
            'user' => [
                'id'       => $user->id,
                'fullname' => $user->fullname,
                'email'    => $user->email,
                'image'    => $user->image,
                'role'     => $user->roles->first()?->name,
            ]
        ]);
    }

    /**
     * Déconnexion
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Déconnexion réussie.'
        ]);
    }
}