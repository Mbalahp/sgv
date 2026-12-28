@extends('layouts.admin.main')
@section('title', 'Perfis de acesso')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4 class="fw-bold">Perfis de acesso</h4>
                <h6>Configure o que cada perfil pode consultar e alterar</h6>
            </div>
            @if (auth()->user()->hasPermission('roles.create'))
                <a href="{{ route('roles.create') }}" class="btn btn-primary">
                    <i class="ti ti-circle-plus me-1"></i>Novo perfil
                </a>
            @endif
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table">
                        <thead class="thead-light">
                            <tr>
                                <th>Perfil</th>
                                <th>Descrição</th>
                                <th>Funcionários</th>
                                <th>Permissões</th>
                                <th class="text-end">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($roles as $role)
                                <tr>
                                    <td>
                                        <span class="fw-semibold">{{ $role->name }}</span>
                                        @if ($role->is_system)
                                            <span class="badge bg-primary ms-1">Sistema</span>
                                        @endif
                                    </td>
                                    <td>{{ $role->description ?: '—' }}</td>
                                    <td>{{ $role->users_count }}</td>
                                    <td>{{ $role->is_system ? 'Todas' : count($role->permissions ?? []) }}</td>
                                    <td class="text-end">
                                        @if (! $role->is_system && auth()->user()->hasPermission('roles.update'))
                                            <a href="{{ route('roles.edit', $role) }}"
                                                class="btn btn-sm btn-outline-primary">Editar</a>
                                        @endif
                                        @if (! $role->is_system && $role->users_count === 0
                                            && auth()->user()->hasPermission('roles.delete'))
                                            <form action="{{ route('roles.destroy', $role) }}" method="POST"
                                                class="d-inline" onsubmit="return confirm('Apagar este perfil?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Apagar</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Ainda não existem perfis.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer">{{ $roles->links() }}</div>
        </div>
    </div>
@endsection
