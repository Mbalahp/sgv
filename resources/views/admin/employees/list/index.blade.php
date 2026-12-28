@extends('layouts.admin.main')
@section('title', 'Funcionários')
@section('content')
    <div class="content">
        {{-- O cabeçalho oferece a criação apenas a quem possui a permissão correspondente. --}}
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

        {{-- Mensagens de sessão confirmam ações concluídas ou explicam recusas do controlador. --}}
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        {{-- A pesquisa é enviada por GET para manter o termo na URL e permitir partilha do filtro. --}}
        <div class="card">
            <div class="card-header">
                <form action="{{ route('employees.index') }}" method="GET" class="d-flex gap-2">
                    <input type="search" name="search" class="form-control" value="{{ $search }}"
                        placeholder="Pesquisar por nome, email ou código">
                    <button class="btn btn-outline-primary" type="submit">Pesquisar</button>
                </form>
            </div>
            <div class="card-body p-0">
                {{-- A tabela permanece utilizável em ecrãs estreitos através do contentor responsivo. --}}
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
                            {{-- Cada linha combina os dados do funcionário com a conta e o perfil associados. --}}
                            @forelse ($employees as $employee)
                                <tr>
                                    {{-- Registos legados podem ainda não possuir código ou conta associada. --}}
                                    <td class="fw-semibold">{{ $employee->code ?? 'Sem código' }}</td>
                                    <td>
                                        <div>{{ $employee->name }}</div>
                                        <small class="text-muted">{{ $employee->email }}</small>
                                    </td>
                                    <td>{{ $employee->phone }}</td>
                                    <td>{{ $employee->user?->role?->name ?? 'Sem perfil' }}</td>
                                    <td>
                                        {{-- O estado vem da conta de autenticação, não de um campo duplicado no funcionário. --}}
                                        @if ($employee->user?->is_active)
                                            <span class="badge bg-success">Ativo</span>
                                        @else
                                            <span class="badge bg-secondary">Inativo</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        {{-- Editar requer conta associada e permissão; a rota também é protegida no servidor. --}}
                                        @if ($employee->user && auth()->user()->hasPermission('employees.update'))
                                            <a href="{{ route('employees.edit', $employee) }}"
                                                class="btn btn-sm btn-outline-primary">Editar</a>
                                        @endif
                                        {{-- A desativação preserva o histórico e impede novos logins sem apagar o registo. --}}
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
                                {{-- Estado vazio apresentado quando a pesquisa ou a tabela não devolve resultados. --}}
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
            {{-- Navega entre páginas sem descartar os parâmetros da pesquisa. --}}
            <div class="card-footer">{{ $employees->links() }}</div>
        </div>
    </div>
@endsection
