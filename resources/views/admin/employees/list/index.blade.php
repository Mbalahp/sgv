@extends('layouts.admin.main')
@section('title', 'Funcionários')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4 class="fw-bold">Funcionários</h4>
                <h6>Contas de acesso e códigos usados para identificar vendas</h6>
            </div>
            @if (auth()->user()->hasPermission('employees.create'))
                <a href="{{ route('employees.create') }}" class="btn btn-primary">
                    <i class="ti ti-circle-plus me-1"></i>Novo funcionário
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
            <div class="card-header">
                <form action="{{ route('employees.index') }}" method="GET" class="d-flex gap-2">
                    <input type="search" name="search" class="form-control" value="{{ $search }}"
                        placeholder="Pesquisar por nome, email ou código">
                    <button class="btn btn-outline-primary" type="submit">Pesquisar</button>
                </form>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table">
                        <thead class="thead-light">
                            <tr>
                                <th>Código</th>
                                <th>Funcionário</th>
                                <th>Telefone</th>
                                <th>Perfil de acesso</th>
                                <th>Estado</th>
                                <th class="text-end">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($employees as $employee)
                                <tr>
                                    <td class="fw-semibold">{{ $employee->code ?? 'Sem código' }}</td>
                                    <td>
                                        <div>{{ $employee->name }}</div>
                                        <small class="text-muted">{{ $employee->email }}</small>
                                    </td>
                                    <td>{{ $employee->phone }}</td>
                                    <td>{{ $employee->user?->role?->name ?? 'Sem perfil' }}</td>
                                    <td>
                                        @if ($employee->user?->is_active)
                                            <span class="badge bg-success">Ativo</span>
                                        @else
                                            <span class="badge bg-secondary">Inativo</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if ($employee->user && auth()->user()->hasPermission('employees.update'))
                                            <a href="{{ route('employees.edit', $employee) }}"
                                                class="btn btn-sm btn-outline-primary">Editar</a>
                                        @endif
                                        @if ($employee->user?->is_active && auth()->user()->hasPermission('employees.delete'))
                                            <form action="{{ route('employees.destroy', $employee) }}" method="POST"
                                                class="d-inline" onsubmit="return confirm('Desativar este funcionário?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Desativar</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        Não foram encontrados funcionários.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer">{{ $employees->links() }}</div>
        </div>
    </div>
@endsection
