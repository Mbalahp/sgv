@extends('layouts.main')
@section('title', 'Customer Details')

@section('content')
          <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Detalhes do cliente</h4>
                    <p class="card-text">
                        Informações detalhadas do cliente
                    </p>
                </div>
                <div class="card-body">

                    <div class="table-responsive no-search">
                        <table class="table datatable">
                            <thead class="thead-light">
                                <tr>
                                    <th>Nome do cliente</th>
                                    <th>Contacto</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>{{$client->name}}</td>
                                    <td>{{$client->phone}}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
