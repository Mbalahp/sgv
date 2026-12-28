@php
    $selectedPermissions = old('permissions', $role?->permissions ?? []);
    $formAction = $role
        ? route('roles.update', $role)
        : route('roles.store');
@endphp

<form action="{{ $formAction }}" method="POST">
    @csrf
    @if ($role)
        @method('PUT')
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="role-name" class="form-label">Nome do perfil</label>
                    <input id="role-name" name="name" class="form-control"
                        value="{{ old('name', $role?->name) }}" maxlength="100" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="role-description" class="form-label">Descrição</label>
                    <input id="role-description" name="description" class="form-control"
                        value="{{ old('description', $role?->description) }}" maxlength="255">
                </div>
            </div>

            <h5 class="mb-3">Permissões por módulo</h5>
            <div class="row">
                @foreach ($permissionGroups as $module => $permissions)
                    <div class="col-xl-4 col-md-6 mb-3">
                        <div class="border rounded h-100">
                            <div class="bg-light p-3 fw-semibold text-capitalize">
                                {{ str_replace('_', ' ', $module) }}
                            </div>
                            <div class="p-3">
                                @foreach ($permissions as $action => $label)
                                    @php($permissionKey = "{$module}.{$action}")
                                    <label class="d-flex align-items-center gap-2 mb-2">
                                        <input type="checkbox" name="permissions[]" value="{{ $permissionKey }}"
                                            @checked(in_array($permissionKey, $selectedPermissions, true))>
                                        <span>{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="card-footer d-flex justify-content-end gap-2">
            <a href="{{ route('roles.index') }}" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-primary">{{ $role ? 'Guardar perfil' : 'Criar perfil' }}</button>
        </div>
    </div>
</form>
