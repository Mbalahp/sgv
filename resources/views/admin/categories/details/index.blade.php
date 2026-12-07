@extends('layouts.main')
@section('title', 'Category Details')

@section('content')
     <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Detalhes da categoria</h4>
                    <p class="card-text">
                        Informações detalhadas da categoria
                    </p>
                </div>
                <div class="card-body">

                    <div class="table-responsive no-search">
                        <table class="table datatable">
                            <thead class="thead-light">
                                <tr>
                                    <th>Nome da categoria</th>
                                    <th>Descrição</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>{{$category->name}}</td>
                                    <td>{{$category->description}}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
