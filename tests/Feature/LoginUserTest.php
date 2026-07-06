<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it("show the login screen", function () {
    $response = $this->get(route("login"));

    $response->assertOk();
   
});

it("logs in a verified user successfully", function () {
    $user = User::factory()->create([
        "email" => "test@example.com",
        "password" => bcrypt("12345678"),
        "email_verified_at" => now(),
    ]);

    $response = $this->post(route("login.store"), [
        "email" => $user->email,
        "password" => "12345678",
    ]);

    $response->assertRedirect(route("dashboard"));
    $this->assertAuthenticatedAs($user);
});

it("does not log in with invalid credentials", function () {
    $user = User::factory()->create([
        "email" => "test@example.com",
        "password" => bcrypt("12345678"),
        "email_verified_at" => now(),
    ]);

    $response = $this->from(route('login'))->post(route("login.store"), [
        "email" => $user->email,
        "password" => "123456789",
    ]);

    $response->assertRedirect(route("login"));
    $response->assertSessionHas("error", "Credenciales Incorrectas");
    $this->assertGuest();
});

it("prevents unverified user from accessing dashboard", function () {
    $user = User::factory()->unverified()->create([
        "email" => "test@example.com",
        "password" => bcrypt("12345678"),
    ]);

    $response = $this->from(route('login'))->post(route("login.store"), [
        "email" => $user->email,
        "password" => "12345678",
    ]);

    $response->assertRedirect(route("dashboard"));
    $this->assertAuthenticated();

    $dashboardResponse = $this->get(route("dashboard"));
    $dashboardResponse->assertRedirect(route("verification.notice"));
});

it("does not access to dashboard if email is not verified", function() {
    $user = User::factory()->create([
        'email_verified_at' => null,
    ]);

    $response = $this->from(route('login'))->post(route("login.store"), [
        "email" => $user->email,
        "password" => "12345678",
    ]);

    $response = $this->actingAs($user)->get(route("dashboard"));
    
    $response->assertRedirect(route("verification.notice"));
});

it("allow access to dashboard if email is verified", function() {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $response = $this->actingAs($user)->get(route("dashboard"));

    
    $response->assertOk();
});

it("fails login if user does not exist", function () {
    $response = $this->from(route('login'))->post(route("login.store"), [
        "email" => "noeexiste@test.com",
        "password" => "12345678",
    ]);

    $response->assertRedirect(route("login"));
    $response->assertSessionHasErrors([
         "email" => "No encontramos una cuenta con ese correo",
    ]);
    $this->assertGuest();
});