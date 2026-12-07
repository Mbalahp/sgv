@extends('layouts.main')
@section('title', 'Supplier Details')
@section('content')
   		
			<div class="content">
				<div class="page-header">
					<div class="add-item d-flex">
						<div class="page-title">
							<h4>Detalhes do fornecedor</h4>
						</div>
					</div>
					<ul class="table-top-head">
					</ul>
				</div>
				<!-- Invoices -->
				<div class="card">
					<div class="card-body">
						<div class="row justify-content-between align-items-center border-bottom mb-3 row-gap-4">
							<div class="col-md-6">
								
								
							</div>
							<div class="col-md-6">
								<div class=" text-end mb-3">
									<p class="mb-1 fw-medium">Data de cadastro:  <span class="text-dark">{{ $supplier->created_at?->format('d/m/Y H:i') ?? 'N/A' }}</span></p>
								</div>
							</div>
						</div>
						<div class="row border-bottom mb-3">
							<div class="col-md-5">
								<div>
									<h4 class="mb-1">{{ $supplier->name }}</h4>
									<p class="mb-1">Endereco : <span class="text-dark">{{ $supplier->address }}</span></p>
									<p class="mb-1">Email : <span class="text-dark">{{ $supplier->email }}</span></p>
									<p>Conctactos : <span class="text-dark">{{ $supplier->phone }}</span></p>
								</div>
							</div>
							<div class="col-md-2">
								<div class="mb-3">
									<p class="text-title mb-2 fw-medium"> </p>
									<div class="mt-3">
											<p>NIF : <span class="text-dark">{{ $supplier->nif }}</span></p>
									</div>
								</div>
							</div>
						</div>
@endsection
