@extends('layouts.main')
@section('title', 'Detalhes da subcategoria')
@section('content')
     <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Detalhes da sub-categoria</h4>
                    <p class="card-text">
                        Informações detalhadas da sub-categoria
                    </p>
                </div>
                <div class="card-body">

                    <div class="table-responsive no-search">
                        <table class="table datatable">
                            <thead class="thead-light">
                                <tr>
                                    <th>Nome da subcategoria</th>
                                    <th>Categoria</th>
                                    <th>Descrição</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>{{ $subcategory->name }}</td>
                                    <td>{{ $subcategory->category?->name ?? 'N/A' }}</td>
                                    <td>{{ $subcategory->description ?: 'N/A' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
