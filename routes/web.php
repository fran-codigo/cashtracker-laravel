<?php

use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;

Route::get("/", function () {
    return view("welcome");
});

// Auth
Route::get("/auth/register", [RegisterController::class, "index"])->name(
    "register",
);
Route::post("/auth/register", [RegisterController::class, "store"])->name(
    "register.store",
);

Route::get("/auth/login", [LoginController::class, "index"])->name("login");

Route::get("/email/verify/{id}/{hash}", function (
    EmailVerificationRequest $request,
) {
    $request->fulfill();
    return redirect()
        ->route("dashboard")
        ->with(
            "success",
            "Tu correo ha sido verificado correctamente, ya puedes iniciar sesión",
        );
})
    ->middleware(["auth", "signed"])
    ->name("verification.verify");

Route::get("/email/verify", function () {
    return view("auth.verify-email");
})
    ->middleware("auth")
    ->name("verification.notice");

Route::get("/dashboard", function () {
    return view("dashboard");
})
    ->middleware(["auth", "verified"])
    ->name("dashboard");
