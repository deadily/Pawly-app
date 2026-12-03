<?php

namespace App\Http\Controllers;

use App\Services\AuthService;
use App\Validators\AuthValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function __construct(
        private AuthService $authService
    ) {}

    public function home()
    {
        return view('index');
    }

    public function showLogin()
    {
        return redirect()->route('home')->with('openLoginModal', true);
    }
    
    public function login(Request $request)
    {
        $validator = AuthValidator::makeLogin($request->all());

        if ($validator->fails()) {
            return $this->redirectBackWithModal($validator->errors()->toArray(), 'openLoginModal');
        }

        try {
            $this->authService->login($validator->validated(), $request);
        } catch (ValidationException $e) {
            return $this->redirectBackWithModal($e->errors(), 'openLoginModal');
        }

        return Gate::allows('view-admin')
            ? redirect()->route('articles.index')
            : redirect()->route('main');
    }

    public function register(Request $request)
    {
        $validator = AuthValidator::makeRegister($request->all());

        if ($validator->fails()) {
            return $this->redirectBackWithModal($validator->errors()->toArray(), 'openRegisterModal');
        }

        $this->authService->register($validator->validated(), $request);

        return $request->boolean('has_pet')
            ? redirect()->route('petreg')
            : redirect()->route('main');
    }

    public function logout(Request $request)
    {
        $this->authService->logout($request);

        return redirect()->route('home');
    }

    private function redirectBackWithModal(array $errors, string $modalFlag)
    {
        return back()
            ->withErrors($errors)
            ->withInput()
            ->with($modalFlag, true);
    }
}
