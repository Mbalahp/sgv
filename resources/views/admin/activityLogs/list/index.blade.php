{{-- Usa o layout administrativo para manter o menu, cabeçalho e estilos comuns do painel. --}}
@extends('layouts.admin.main')

{{-- Define o título apresentado pelo layout para esta página do histórico. --}}
@section('title', 'Registo de atividades')

@section('content')
    {{-- Agrupa o conteúdo da página dentro da área principal do painel. --}}
    <div class="content">
        {{-- Identifica o módulo e resume as atividades que podem aparecer no histórico. --}}
        <div class="page-header">
            <div class="page-title">
                <h4 class="fw-bold">Registo de atividades</h4>
                <h6>Sessões, funcionários, perfis de acesso e vendas</h6>
            </div>
        </div>

        {{-- O cartão contém a listagem paginada dos registos de auditoria. --}}
        <div class="card">
            <div class="card-body p-0">
                {{-- Permite deslocamento horizontal em ecrãs estreitos sem quebrar a tabela. --}}
                <div class="table-responsive">
                    <table class="table">
                        {{-- Os cabeçalhos descrevem quem realizou a ação, o que aconteceu e o contexto. --}}
                        <thead class="thead-light">
                            <tr>
                                <th>Data</th>
                                <th>Utilizador</th>
                                <th>Ação</th>
                                <th>Descrição</th>
                                <th>Registo relacionado</th>
                                <th>Endereço IP</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- Cada item representa um registo de atividade carregado pelo controlador. --}}
                            @forelse ($activities as $activity)
                                <tr>
                                    {{-- Mostra a data e hora completas em formato local. --}}
                                    <td>{{ $activity->created_at->format('d/m/Y H:i:s') }}</td>

                                    {{-- A relação pode estar vazia se a conta associada tiver sido removida. --}}
                                    <td>{{ $activity->user?->name ?? 'Conta removida' }}</td>

                                    {{-- A ação é guardada como uma chave estável, por exemplo, "sales.created". --}}
                                    <td><span class="badge bg-light text-dark">{{ $activity->action }}</span></td>

                                    {{-- A descrição legível é gravada no momento em que a atividade acontece. --}}
                                    <td>{{ $activity->description }}</td>

                                    {{-- O assunto usa uma relação polimórfica; apresenta o tipo e o ID sem depender
                                         de uma tabela específica para cada módulo. --}}
                                    <td>
                                        @if ($activity->subject_type)
                                            {{ class_basename($activity->subject_type) }} #{{ $activity->subject_id }}
                                        @else
                                            —
                                        @endif
                                    </td>

                                    {{-- O IP pode não estar disponível em execuções sem uma requisição HTTP. --}}
                                    <td>{{ $activity->ip_address ?: '—' }}</td>
                                </tr>
                            {{-- Apresenta uma mensagem própria quando ainda não há atividades para listar. --}}
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        Ainda não existem atividades registadas.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Mantém a navegação entre páginas fornecida pela paginação do controlador. --}}
            <div class="card-footer">{{ $activities->links() }}</div>
        </div>
    </div>
@endsection
