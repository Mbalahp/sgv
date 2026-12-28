@extends('layouts.admin.main')
@section('title', 'Perfis de acesso')
@section('content')
    <div class="content">
        {{-- O cabeçalho disponibiliza criação somente para perfis autorizados. --}}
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

        {{-- Apresenta confirmações e erros devolvidos pelas operações de perfil. --}}
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        {{-- A tabela resume perfis, utilização, número de permissões e ações permitidas. --}}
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
                            {{-- withCount('users') fornece o total sem carregar todas as contas associadas. --}}
                            @forelse ($roles as $role)
                                <tr>
                                    <td>
                                        <span class="fw-semibold">{{ $role->name }}</span>
                                        {{-- O perfil do sistema é protegido e tem sempre todas as permissões. --}}
                                        @if ($role->is_system)
                                            <span class="badge bg-primary ms-1">Sistema</span>
                                        @endif
                                    </td>
                                    <td>{{ $role->description ?: '—' }}</td>
                                    <td>{{ $role->users_count }}</td>
                                    {{-- Para perfis comuns, o valor é a quantidade de chaves gravadas no JSON. --}}
                                    <td>{{ $role->is_system ? 'Todas' : count($role->permissions ?? []) }}</td>
                                    <td class="text-end">
                                        @if (auth()->user()->hasPermission('roles.update'))
                                            <a href="{{ route('roles.edit', $role) }}"
                                                class="btn btn-sm btn-outline-primary">
                                                {{ $role->is_system ? 'Destino de login' : 'Editar' }}
                                            </a>
                                        @endif
                                        {{-- Só perfis sem contas podem ser apagados; o controlador repete a validação. --}}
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
                                {{-- Mensagem exibida quando não existe nenhum perfil para apresentar. --}}
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Ainda não existem perfis.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            {{-- Mantém a paginação do conjunto de perfis. --}}
            <div class="card-footer">{{ $roles->links() }}</div>
        </div>
    </div>
@endsection
