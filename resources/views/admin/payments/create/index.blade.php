{{-- View de criação de pagamento. --}}
@extends('layouts.admin.main')
@section('title', 'Novo pagamento')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4 class="fw-bold">Novo pagamento</h4>
                <h6>Registe um pagamento associado a uma venda</h6>

                <form action="{{ $payment ? route('payments.update', $payment) : route('payments.store') }}" method="POST">
                    @csrf
                    @if ($payment)
                        @method('PUT')
                    @endif
                    <div class="card">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="sale_id" class="form-label">Venda</label>
                                    <select id="sale_id" name="sale_id" class="form-select" required>
                                        <option value="">Selecione uma venda</option>
                                        @foreach ($sales as $saleOption)
                                            <option value="{{ $saleOption->id }}" @selected((string) old('sale_id', $selectedSaleId) === (string) $saleOption->id)>
                                                Venda #{{ $saleOption->id }}||
                                                {{ $saleOption->client?->name ?? 'Sem cliente' }}||
                                                Total {{ number_format((float) $saleOption->total, 2, ',', '.') }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="amount" class="form-label">Valor pago</label>
                                    <input id="amount" name="amount" type="number" class="form-control" min="0.01"
                                        step="0.01" value="{{ old('amount', $payment?->amount) }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="method" class="form-label">Método</label>
                                    <select id="method" name="method" class="form-select" required>
                                        @foreach ([
                                                    'cash' => 'Dinheiro',
                                                    'card' => 'Cartão',
                                                    ] as $value => $label)
                                            <option value="{{ $value }}" @selected(old('method', $payment?->method ?? 'cash') === $value)>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="paid_at" class="form-label">Data e hora</label>
                                    <input id="paid_at" name="paid_at" type="datetime-local" class="form-control"
                                        value="{{ old('paid_at', $payment?->paidAt?->format('Y-m-d\TH:i') ?? now()->format('Y-m-d\TH:i')) }}"
                                        required>
                                </div>
                                <div class="col-12">
                                    <label for="notes" class="form-label">Observações (opcional)</label>
                                    <textarea id="notes" name="notes" class="form-control" rows="3" maxlength="1000">{{ old('notes', $payment?->notes) }}</textarea>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">
                                {{ $payment ? 'Guardar alterações' : 'Registar pagamento' }}
                            </button>
                        </div>
                    </div>
                </form>


            </div>
        @endsection
