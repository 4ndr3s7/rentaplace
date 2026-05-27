<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * AuthController gestiona la autenticación del sistema:
 * Inicios de sesión, registro de nuevos usuarios y cierre de sesión.
 */
class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', 'in:tenant,owner'],
            'photo' => ['nullable', 'image', 'max:2048'], // Validación para la foto de perfil
        ]);

        $user = \App\Models\User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
            'role' => $validated['role'],
            'photo' => $validated['photo'] ? $validated['photo']->store('photos', 'public') : null, // Guardar la foto si se subió, o null si no
        ]);

        Auth::login($user);

        return redirect()->route('dashboard')->with('success', 'Cuenta creada exitosamente.');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required']
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            // Redirect to dashboard or properties
            return redirect()->route('dashboard')->with('success', 'Bienvenido al sistema');
        }
        
        return back()->withErrors([
            'email' => 'Las credenciales no son correctas.',
        ])->onlyInput('email');
    }

    public function dashboard()
    {
        // En lugar de una vista separada, podemos usar la de inmuebles como dashboard si quieres,
        // pero crearemos una vista simple para cumplir el requerimiento
        return view('dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        // Redirigir a la página de bienvenida (raíz) en lugar de login
        return redirect('/')->with('success', 'Sesión cerrada correctamente');
    }
}
