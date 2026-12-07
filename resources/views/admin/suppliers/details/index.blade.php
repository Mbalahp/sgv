@extends('layouts.main')
@section('title', 'Supplier Details')
@section('content')
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Detalhes do fornecedor</h4>
                    <p class="card-text">
                        Informações detalhadas do fornecedor
                    </p>
                </div>
                <div class="card-body">

                    <div class="table-responsive no-search">
                        <table class="table datatable">
                            <thead class="thead-light">
                                <tr>
                                    <th>Nome do Fornecedor</th>
                                    <th>Email</th>
                                    <th>Contacto</th>
                                    <th>Endereço</th>
                                    <th>Hora de criação</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>{{ $supplier->name }}</td>
                                    <td>{{ $supplier->email }}</td>
                                    <td>{{ $supplier->phone }}h</td>
                                    <td>{{ $supplier->address }}</td>
                                    <td>{{ $supplier->created_at?->format('H:i') ?? 'N/A' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
