<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="{{ asset('build/assets/app-04f22311.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .form-section {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }
        .form-section h6 {
            font-size: 1.125rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 1rem;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 0.5rem;
        }
        .input-group {
            margin-bottom: 1rem;
        }
        .input-group label {
            display: block;
            font-size: 0.875rem;
            font-weight: 500;
            color: #6b7280;
            margin-bottom: 0.5rem;
        }
        .input-group input, .input-group select, .input-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 0.875rem;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .input-group input:focus, .input-group select:focus, .input-group textarea:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
    </style>
    <title>SAGIF - Registro</title>
</head>
<body class="antialiased text-gray-900">
    <div class="w-full p-0">
        @include('partials.header')

        <!-- MAIN -->
        <main class="main-content" style="padding-top: 17vh;">
            <div class="w-full px-4">
                <h2 class="mb-4 text-2xl font-semibold">Registro de Usuario</h2>

                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 max-w-md mx-auto">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="form-section">
                            <h6>Información del Usuario</h6>

                            <!-- Name -->
                            <div class="input-group">
                                <label for="name">Nombre</label>
                                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
                                @error('name')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Email Address -->
                            <div class="input-group">
                                <label for="email">Correo Electrónico</label>
                                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
                                @error('email')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Password -->
                            <div class="input-group">
                                <label for="password">Contraseña</label>
                                <input id="password" type="password" name="password" required autocomplete="new-password">
                                @error('password')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Confirm Password -->
                            <div class="input-group">
                                <label for="password_confirmation">Confirmar Contraseña</label>
                                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
                                @error('password_confirmation')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Indicador -->
                            <div class="input-group">
                                <label for="indicador">Indicador</label>
                                <input id="indicador" type="text" name="indicador" value="{{ old('indicador') }}" required autocomplete="off">
                                @error('indicador')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Gerencia -->
                            <div class="input-group">
                                <label for="gerencia">Gerencia</label>
                                <input id="gerencia" type="text" name="gerencia" value="{{ old('gerencia') }}" required autocomplete="off">
                                @error('gerencia')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="flex items-center justify-between mt-6">
                            <a class="underline text-sm text-gray-600 hover:text-gray-900" href="{{ route('login') }}">
                                ¿Ya tienes cuenta?
                            </a>

                            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md transition duration-200">
                                Registrarse
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
