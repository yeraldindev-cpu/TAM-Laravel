@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/pages/profile.css') }}?v={{ @filemtime(public_path('assets/css/pages/profile.css')) }}">
@endpush

@section('title', 'Mi perfil')

@section('content')
<div class="profile-page">
    <section class="profile-hero">
        <div>
            <p class="profile-kicker">Módulo de usuario</p>
            <h1>Mi perfil</h1>
            <p class="profile-subtitle">Actualiza tus datos personales y contacto desde aquí.</p>
        </div>

        <div class="profile-summary">
            @if($user->foto_perfil)
                <img class="profile-avatar-image" src="{{ asset($user->foto_perfil) }}" alt="Foto de perfil de {{ $user->nombre_completo }}">
            @else
                <span class="profile-avatar">{{ strtoupper(substr($user->nombre_completo ?? 'U', 0, 1)) }}</span>
            @endif
            <div>
                <strong>{{ $user->nombre_completo }}</strong>
                <span>{{ $user->user_name }}</span>
            </div>
        </div>
    </section>

    @if(session('status'))
        <div class="profile-alert success">{{ session('status') }}</div>
    @endif

    <div class="profile-grid">
        <section class="profile-card profile-card-full">
            <div class="card-header">
                <h2>Datos personales</h2>
                <p>Nombre, correo, usuario, documento y contacto.</p>
            </div>

            <form action="{{ route('profile.update') }}" method="POST" class="profile-form" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <section class="photo-upload-panel">
                    <div class="photo-upload-preview">
                        @if($user->foto_perfil)
                            <img id="profilePhotoPreview" src="{{ asset($user->foto_perfil) }}" alt="Vista previa de foto de perfil">
                        @else
                            <span id="profilePhotoPreviewFallback" class="preview-fallback">{{ strtoupper(substr($user->nombre_completo ?? 'U', 0, 1)) }}</span>
                            <img id="profilePhotoPreview" src="" alt="Vista previa de foto de perfil" class="hidden">
                        @endif
                    </div>

                    <div class="photo-upload-copy">
                        <h3>Foto de perfil</h3>
                        <p>Se mostrará junto al saludo en el encabezado de la tienda.</p>
                        <label class="file-upload-field" for="fotoPerfilInput">Seleccionar imagen</label>
                        <input id="fotoPerfilInput" type="file" name="foto_perfil" accept="image/png,image/jpeg,image/webp">
                        <small class="hint">Formatos permitidos: JPG, PNG, WEBP. Tamaño máximo: 5MB.</small>
                        <small id="photoUploadMessage" class="hint hidden" aria-live="polite"></small>
                        @error('foto_perfil')<small>{{ $message }}</small>@enderror
                    </div>
                </section>

                <div class="form-grid two-columns">
                    <label>
                        <span>Nombre completo</span>
                        <input type="text" name="nombre_completo" value="{{ old('nombre_completo', $user->nombre_completo) }}" required>
                        @error('nombre_completo')<small>{{ $message }}</small>@enderror
                    </label>

                    <label>
                        <span>Usuario</span>
                        <input type="text" name="user_name" value="{{ old('user_name', $user->user_name) }}" required>
                        @error('user_name')<small>{{ $message }}</small>@enderror
                    </label>

                    <label>
                        <span>Tipo de documento</span>
                        <input type="text" name="tipo_documento" value="{{ old('tipo_documento', $user->tipo_documento) }}" required>
                        @error('tipo_documento')<small>{{ $message }}</small>@enderror
                    </label>

                    <label>
                        <span>Identificación</span>
                        <input type="text" name="identificacion" value="{{ old('identificacion', $user->identificacion) }}" required>
                        @error('identificacion')<small>{{ $message }}</small>@enderror
                    </label>

                    <label>
                        <span>Fecha de nacimiento</span>
                        <input type="date" name="fecha_nacimiento" value="{{ old('fecha_nacimiento', optional($user->fecha_nacimiento)->format('Y-m-d') ?? $user->fecha_nacimiento) }}" max="{{ now()->subDay()->format('Y-m-d') }}" required>
                        @error('fecha_nacimiento')<small>{{ $message }}</small>@enderror
                    </label>

                    <label>
                        <span>Correo electrónico</span>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
                        @error('email')<small>{{ $message }}</small>@enderror
                    </label>

                    <label>
                        <span>Teléfono</span>
                        <input type="text" name="telefono" value="{{ old('telefono', $user->telefonoUsuario?->telefono ?? '') }}" placeholder="Opcional">
                        @error('telefono')<small>{{ $message }}</small>@enderror
                    </label>

                    <label>
                        <span>Dirección</span>
                        <input type="text" name="direccion" value="{{ old('direccion', $user->direccionUsuario?->direccion ?? '') }}" placeholder="Opcional">
                        @error('direccion')<small>{{ $message }}</small>@enderror
                    </label>
                </div>

                <div class="form-grid four-columns">
                    <label>
                        <span>Barrio</span>
                        <input type="text" name="barrio" value="{{ old('barrio', $user->direccionUsuario?->barrio ?? '') }}" placeholder="Opcional">
                        @error('barrio')<small>{{ $message }}</small>@enderror
                    </label>

                    <label>
                        <span>País</span>
                        <select id="countrySelect" name="pais">
                            @php
                                $countryValue = old('pais', $user->direccionUsuario?->pais ?? 'Colombia');
                            @endphp
                            <option value="" {{ $countryValue === '' ? 'selected' : '' }}>Selecciona un país</option>
                            <option value="Colombia" {{ $countryValue === 'Colombia' ? 'selected' : '' }}>Colombia</option>
                            <option value="Argentina" {{ $countryValue === 'Argentina' ? 'selected' : '' }}>Argentina</option>
                            <option value="Chile" {{ $countryValue === 'Chile' ? 'selected' : '' }}>Chile</option>
                            <option value="Ecuador" {{ $countryValue === 'Ecuador' ? 'selected' : '' }}>Ecuador</option>
                            <option value="Mexico" {{ $countryValue === 'Mexico' ? 'selected' : '' }}>México</option>
                            <option value="Peru" {{ $countryValue === 'Peru' ? 'selected' : '' }}>Perú</option>
                            <option value="Venezuela" {{ $countryValue === 'Venezuela' ? 'selected' : '' }}>Venezuela</option>
                            <option value="Otro" {{ !in_array($countryValue, ['', 'Colombia', 'Argentina', 'Chile', 'Ecuador', 'Mexico', 'Peru', 'Venezuela']) ? 'selected' : '' }}>Otro</option>
                        </select>
                        @error('pais')<small>{{ $message }}</small>@enderror
                    </label>

                    <label id="departmentSelectWrap">
                        <span>Departamento</span>
                        <select id="departmentSelect" name="departamento"></select>
                        @error('departamento')<small>{{ $message }}</small>@enderror
                    </label>

                    <label id="citySelectWrap">
                        <span>Ciudad</span>
                        <select id="citySelect" name="ciudad"></select>
                        @error('ciudad')<small>{{ $message }}</small>@enderror
                    </label>

                    <label id="departmentTextWrap" class="hidden">
                        <span>Departamento / Estado / Provincia</span>
                        <input id="departmentText" type="text" name="departamento_text" value="" placeholder="Ingresa tu departamento o estado">
                    </label>

                    <label id="cityTextWrap" class="hidden">
                        <span>Ciudad</span>
                        <input id="cityText" type="text" name="ciudad_text" value="" placeholder="Ingresa tu ciudad">
                    </label>
                </div>

                <div class="form-actions">
                    <button type="submit" class="primary-btn">Guardar cambios</button>
                </div>
            </form>
        </section>

        <section class="profile-card password-cta-card">
            <div class="card-header">
                <h2>Seguridad de la cuenta</h2>
                <p>Actualiza tu contraseña y protege el acceso a tu cuenta.</p>
            </div>

            <div class="password-cta-actions">
                <a href="{{ route('profile.password.edit') }}" class="secondary-btn link-btn">Ir a cambiar contraseña</a>
            </div>
        </section>

        <section class="profile-card password-cta-card">
            <div class="card-header">
                <h2>Historial de compras y pedidos</h2>
                <p>Consulta tus pedidos realizados, estados de compra y seguimiento.</p>
            </div>

            <div class="password-cta-actions">
                <a href="{{ route('orders.history') }}" class="primary-btn link-btn">Ver historial y seguimiento</a>
            </div>
        </section>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const fileInput = document.getElementById('fotoPerfilInput');
    const previewImage = document.getElementById('profilePhotoPreview');
    const previewFallback = document.getElementById('profilePhotoPreviewFallback');
    const uploadMessage = document.getElementById('photoUploadMessage');
    const maxPhotoSizeBytes = 5 * 1024 * 1024;

    const countrySelect = document.getElementById('countrySelect');
    const departmentSelect = document.getElementById('departmentSelect');
    const citySelect = document.getElementById('citySelect');
    const departmentSelectWrap = document.getElementById('departmentSelectWrap');
    const citySelectWrap = document.getElementById('citySelectWrap');
    const departmentTextWrap = document.getElementById('departmentTextWrap');
    const cityTextWrap = document.getElementById('cityTextWrap');
    const departmentText = document.getElementById('departmentText');
    const cityText = document.getElementById('cityText');

    const colombiaGeo = {
        'Amazonas': ['Leticia'],
        'Antioquia': ['Medellin', 'Bello', 'Itagui', 'Envigado', 'Rionegro'],
        'Arauca': ['Arauca', 'Saravena'],
        'Atlantico': ['Barranquilla', 'Soledad', 'Malambo'],
        'Bolivar': ['Cartagena', 'Magangue'],
        'Boyaca': ['Tunja', 'Duitama', 'Sogamoso'],
        'Caldas': ['Manizales', 'Villamaria'],
        'Caqueta': ['Florencia'],
        'Casanare': ['Yopal'],
        'Cauca': ['Popayan'],
        'Cesar': ['Valledupar'],
        'Choco': ['Quibdo'],
        'Cordoba': ['Monteria'],
        'Cundinamarca': ['Soacha', 'Facatativa', 'Girardot', 'Zipaquira'],
        'Distrito Capital': ['Bogota'],
        'Guainia': ['Inirida'],
        'Guaviare': ['San Jose del Guaviare'],
        'Huila': ['Neiva', 'Pitalito'],
        'La Guajira': ['Riohacha', 'Maicao'],
        'Magdalena': ['Santa Marta'],
        'Meta': ['Villavicencio'],
        'Narino': ['Pasto', 'Tumaco'],
        'Norte de Santander': ['Cucuta', 'Ocaña'],
        'Putumayo': ['Mocoa'],
        'Quindio': ['Armenia'],
        'Risaralda': ['Pereira', 'Dosquebradas'],
        'San Andres y Providencia': ['San Andres'],
        'Santander': ['Bucaramanga', 'Floridablanca', 'Giron'],
        'Sucre': ['Sincelejo'],
        'Tolima': ['Ibague'],
        'Valle del Cauca': ['Cali', 'Palmira', 'Buenaventura', 'Tulua'],
        'Vaupes': ['Mitu'],
        'Vichada': ['Puerto Carreno']
    };

    const oldDepartamento = @json(old('departamento', $user->direccionUsuario?->departamento ?? ''));
    const oldCiudad = @json(old('ciudad', $user->direccionUsuario?->ciudad ?? ''));

    function clearSelect(selectEl, placeholderText) {
        if (!selectEl) {
            return;
        }

        selectEl.innerHTML = '';
        const placeholder = document.createElement('option');
        placeholder.value = '';
        placeholder.textContent = placeholderText;
        selectEl.appendChild(placeholder);
    }

    function fillDepartments(selectedDepartment) {
        clearSelect(departmentSelect, 'Selecciona un departamento');
        Object.keys(colombiaGeo).forEach(function (department) {
            const option = document.createElement('option');
            option.value = department;
            option.textContent = department;
            if (department === selectedDepartment) {
                option.selected = true;
            }
            departmentSelect.appendChild(option);
        });
    }

    function fillCities(department, selectedCity) {
        clearSelect(citySelect, 'Selecciona una ciudad');

        if (!department || !colombiaGeo[department]) {
            return;
        }

        colombiaGeo[department].forEach(function (city) {
            const option = document.createElement('option');
            option.value = city;
            option.textContent = city;
            if (city === selectedCity) {
                option.selected = true;
            }
            citySelect.appendChild(option);
        });
    }

    function applyGeoMode() {
        const selectedCountry = countrySelect ? countrySelect.value : '';
        const isColombia = selectedCountry === 'Colombia' || selectedCountry === '';

        if (isColombia) {
            departmentSelectWrap.classList.remove('hidden');
            citySelectWrap.classList.remove('hidden');
            departmentTextWrap.classList.add('hidden');
            cityTextWrap.classList.add('hidden');

            departmentSelect.name = 'departamento';
            citySelect.name = 'ciudad';
            departmentText.name = '';
            cityText.name = '';

            const targetDept = departmentSelect.value || oldDepartamento;
            fillDepartments(targetDept);
            fillCities(departmentSelect.value || targetDept, citySelect.value || oldCiudad);
        } else {
            departmentSelectWrap.classList.add('hidden');
            citySelectWrap.classList.add('hidden');
            departmentTextWrap.classList.remove('hidden');
            cityTextWrap.classList.remove('hidden');

            departmentSelect.name = '';
            citySelect.name = '';
            departmentText.name = 'departamento';
            cityText.name = 'ciudad';

            departmentText.value = oldDepartamento;
            cityText.value = oldCiudad;
        }
    }

    if (!fileInput || !previewImage) {
        // Si por alguna razón no está el bloque de foto, seguimos con el resto de UX.
    } else {
        fileInput.addEventListener('change', function (event) {
            const file = event.target.files && event.target.files[0];
            if (!file) {
                return;
            }

            if (file.size > maxPhotoSizeBytes) {
                event.target.value = '';
                if (uploadMessage) {
                    uploadMessage.textContent = 'La imagen supera 5 MB. Selecciona un archivo más ligero.';
                    uploadMessage.classList.remove('hidden');
                }
                return;
            }

            if (uploadMessage) {
                uploadMessage.textContent = 'Imagen lista para guardar.';
                uploadMessage.classList.remove('hidden');
            }

            const reader = new FileReader();
            reader.onload = function (e) {
                previewImage.src = e.target?.result || '';
                previewImage.classList.remove('hidden');
                if (previewFallback) {
                    previewFallback.classList.add('hidden');
                }
            };
            reader.readAsDataURL(file);
        });
    }

    if (countrySelect && departmentSelect && citySelect) {
        applyGeoMode();

        countrySelect.addEventListener('change', function () {
            applyGeoMode();
        });

        departmentSelect.addEventListener('change', function () {
            fillCities(departmentSelect.value, '');
        });
    }
});
</script>
@endpush