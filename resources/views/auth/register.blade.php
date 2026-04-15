<!DOCTYPE html>
<html lang='es'>
<head>
<meta charset='UTF-8'>
<title>Registro - RentAPlace</title>
<style>
body{
font-family: Arial, sans-serif;
background:#f4f4f4;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}
.card{
background:white;
padding:30px;
border-radius:10px;
width:400px;
box-shadow:0 0 10px rgba(0,0,0,0.1);
}
input, select {
width:100%;
padding:10px;
margin-top:8px;
margin-bottom:15px;
box-sizing:border-box;
border: 1px solid #ccc;
border-radius: 4px;
}
button{
width:100%;
padding:10px;
background:#111827;
color:white;
border:none;
cursor:pointer;
border-radius:5px;
margin-top: 10px;
}
.error{
color:red;
font-size:14px;
margin-top: -10px;
margin-bottom: 10px;
display: block;
}
</style>
</head>
<body>
<div class='card'>
<h2>Crear nueva cuenta</h2>
<form action='{{ route('register.post') }}' method='POST'>
@csrf
<label>Nombre Completo</label>
<input type='text' name='name' value='{{ old('name') }}' required>
@error('name')<span class='error'>{{ $message }}</span>@enderror

<label>Correo electrónico</label>
<input type='email' name='email' value='{{ old('email') }}' required>
@error('email')<span class='error'>{{ $message }}</span>@enderror

<label>Contraseña</label>
<input type='password' name='password' required minlength="8">
@error('password')<span class='error'>{{ $message }}</span>@enderror

<label>Selecciona tu Rol</label>
<select name="role" required>
    <option value="tenant">Quiero alquilar (Arrendatario)</option>
    <option value="owner">Quiero publicar inmuebles (Propietario)</option>
</select>
@error('role')<span class='error'>{{ $message }}</span>@enderror

<button type='submit'>Registrarme</button>

<div style="text-align: center; margin-top: 15px; font-size: 14px;">
    <a href="{{ route('login') }}" style="color: #111827;">¿Ya tienes cuenta? Inicia sesión aquí</a>
</div>
</form>
</div>
</body>
</html>
