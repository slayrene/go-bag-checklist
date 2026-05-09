<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\AbstractProvider;

class UserController extends Controller
{
    protected final $userService;

    public function __construct(UserService $service)
    {
        $this->userService = $service;
    }

    public function index(Request $request)
    {
        $search  = $request->string('search') ?? '';
        $entries = $request->integer('entries') ?? 10;

        $users = $this->userService->index($search, $entries);

        return response()->json([
            'success' => true,
            'users' => $users
        ]);
    }

    public function show(int $id)
    {
        $user = $this->userService->show($id);

        return response()->json([
            'success' => true,
            'user' => $user
        ]);
    }

    public function getCount()
    {
        $count = $this->userService->getCount();

        return response()->json([
            'success' => true,
            'count' => $count
        ]);
    }

    public function usersWithNoCurrentYearGobag()
    {
        $users = $this->userService->usersWithNoCurrentYearGobag();

        return response()->json([
            'success' => true,
            'users' => $users,
            'year' => now()->year,
        ]);
    }

    public function store(UserRequest $request)
    {
        $this->userService->store($request);

        return response()->json([
            'success' => true,
            'message' => 'User created successfully',
        ], 201);
    }

    public function update(UserRequest $request, int $id)
    {
        $this->userService->update($request, $id);

        return response()->json([
            'success' => true,
            'message' => 'User updated successfully',
        ]);
    }

    public function gobags(int $id)
    {
        $gobags = $this->userService->gobags($id);

        return response()->json([
            'success' => true,
            'gobags'  => $gobags
        ]);
    }

    public function delete(int $id)
    {
        $this->userService->delete($id);

        return response()->json([
            'success' => true,
            'message' => 'User deleted successfully'
        ]);
    }    
    
    public function redirectToAzure()
    {
        /** @var mixed $azureDriver */
        $azureDriver = Socialite::driver('azure');

        return $azureDriver->stateless()->redirect();
    }

    public function handleAzureCallback()
    {
        try {
            /** @var AbstractProvider $azureDriver */
            $azureDriver = Socialite::driver('azure');
            $azureUser = $azureDriver->stateless()->user();
            $superAdminEmail = explode(',', env('SUPER_ADMIN_EMAILS', ''));

            $user = User::where('email', $azureUser->getEmail())->first();

            if (!$user) {
                $user = User::create([
                    'name'              => $azureUser->getName() ?? $azureUser->getNickname() ?? $azureUser->getEmail(),
                    'email'             => $azureUser->getEmail(),
                    'microsoft_id'      => $azureUser->getId(),
                    'email_verified_at' => now(),
                    'password'          => Hash::make(Str::random(24)),
                ])->assignRole(
                    in_array($azureUser->getEmail(), $superAdminEmail)
                        ? 'Super Admin'
                        : 'Personnel'
                );
            }

            // Log them into Laravel
            Auth::login($user);
            
            activity('[Auth]')
                ->causedBy($user)
                ->event('LOGIN')
                ->log( $user->wasRecentlyCreated
                        ? 'New user created and logged in via Azure'
                        : 'User logged in via Azure'
                );

            // Create a token for your Vue Frontend (if using Sanctum)
            $token = $user->createToken('auth_token')->plainTextToken;

            $redirectUrl = rtrim(config('services.azure.frontend_redirect', '/'), '/');
            
            return redirect()->away($redirectUrl . '/?' . http_build_query([
                'token'    => $token,
                'provider' => 'azure',
            ]));
            
        } catch (\Exception $e) {   
            return response()->json([
                'success' => false,
                'message' => 'Unable to authenticate with Azure at this time.',
            ], 500);
        }
    }

    public function me(Request $request)
    {
        try {
            $user = $this->userService->me($request);

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthenticated.',
                ], 401);
            }

            return response()->json([
                'success' => true,
                'user' => $user,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to fetch user profile',
            ], 500);
        }
    }

    public function logout(Request $request)
    {
        try {
            $user = $request->user();
            $user->currentAccessToken()->delete();

            activity('[Auth]')
                ->causedBy($user)   // specific user
                ->event('logout')   // custom event
                ->log('User logged out');

            return response()->json([
                'success' => true,
                'message' => 'Logged out successfully',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to logout at this time.',
            ], 500);
        }
    }
}
