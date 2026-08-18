<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight font-sans">
            Mi Perfil
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto">
        <p class="mt-2 text-gray-900 font-sans mb-6">Gestiona tu información personal y seguridad</p>

        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-1">
                <x-dashboard.card>
                    <x-slot name="header">
                        <div class="px-6 py-4 border-b border-gray-100">
                            <h3 class="text-lg font-semibold text-gray-900 font-sans">Foto de Perfil</h3>
                        </div>
                    </x-slot>
                    <div class="p-6">
                        <div class="flex flex-col items-center">
                            @if($user->profile_photo_path)
                                <img src="{{ Storage::url($user->profile_photo_path) }}"
                                     alt="{{ $user->name }}"
                                     class="w-32 h-32 rounded-full object-cover mb-4 border-4 border-primary-100">
                            @else
                                <div class="w-32 h-32 rounded-full bg-primary-100 flex items-center justify-center mb-4 border-4 border-primary-200">
                                    <span class="text-4xl font-bold text-primary-600">{{ substr($user->name, 0, 1) }}</span>
                                </div>
                            @endif
                            <p class="text-base text-gray-500 font-sans text-center">JPG, PNG, GIF o WebP<br>Máx 2MB</p>
                        </div>
                    </div>
                </x-dashboard.card>
            </div>

            <div class="lg:col-span-2 space-y-6">
                <x-dashboard.card>
                    <x-slot name="header">
                        <div class="px-6 py-4 border-b border-gray-100">
                            <h3 class="text-lg font-semibold text-gray-900 font-sans">Información Personal</h3>
                        </div>
                    </x-slot>
                    <div class="p-6">
                        <form action="{{ route('admin.perfil.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="space-y-5">
                                <div>
                                    <label for="name" class="block text-sm font-medium text-gray-900 mb-1">Nombre Completo</label>
                                    <input type="text"
                                           name="name"
                                           id="name"
                                           value="{{ old('name', $user->name) }}"
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors"
                                           required>
                                    @error('name')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-900 mb-1">Correo Electrónico</label>
                                    <input type="email"
                                           name="email"
                                           id="email"
                                           value="{{ old('email', $user->email) }}"
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors"
                                           required>
                                    @error('email')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="avatar" class="block text-sm font-medium text-gray-900 mb-1">Cambiar Foto de Perfil</label>
                                    <input type="file"
                                           name="avatar"
                                           id="avatar"
                                           accept="image/jpeg,image/png,image/gif,image/webp"
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-primary-50 file:text-primary-700 file:font-medium file:cursor-pointer hover:file:bg-primary-100">
                                    @error('avatar')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="pt-2">
                                    <button type="submit" class="w-full sm:w-auto btn-primary">
                                        Guardar Cambios
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </x-dashboard.card>

                <x-dashboard.card>
                    <x-slot name="header">
                        <div class="px-6 py-4 border-b border-gray-100">
                            <h3 class="text-lg font-semibold text-gray-900 font-sans">Cambiar Contraseña</h3>
                        </div>
                    </x-slot>
                    <div class="p-6">
                        <form action="{{ route('admin.perfil.password.update') }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="space-y-5">
                                <div>
                                    <label for="current_password" class="block text-sm font-medium text-gray-900 mb-1">Contraseña Actual</label>
                                    <input type="password"
                                           name="current_password"
                                           id="current_password"
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors"
                                           required>
                                    @error('current_password')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="password" class="block text-sm font-medium text-gray-900 mb-1">Nueva Contraseña</label>
                                    <input type="password"
                                           name="password"
                                           id="password"
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors"
                                           required>
                                    @error('password')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="password_confirmation" class="block text-sm font-medium text-gray-900 mb-1">Confirmar Nueva Contraseña</label>
                                    <input type="password"
                                           name="password_confirmation"
                                           id="password_confirmation"
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors"
                                           required>
                                    @error('password_confirmation')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="pt-2">
                                    <button type="submit" class="w-full sm:w-auto btn-secondary">
                                        Cambiar Contraseña
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </x-dashboard.card>
            </div>
        </div>
    </div>
</x-app-layout>