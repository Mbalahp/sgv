@extends('layouts.main')
@section('title', 'Products Details')
@section('content')
  <div class="content">
				<div class="page-header">
					<div class="add-item d-flex">
						<div class="page-title">
							<h4>Detalhes do Produto</h4>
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
								<div class="mb-2 invoice-logo">
								</div>
							</div>
							<div class="col-md-6">
								<div class=" text-end mb-3">
									<p class="mb-1 fw-medium">Created Date : <span class="text-dark">{{ $product->entryDate }}</span> </p>
									<p class="fw-medium">Due Date : <span class="text-dark">{{ $product->expirationDate }}</span> </p>
                                    <p class="mb-1 fw-medium">Created Date : <span class="text-dark"></span>{{ $product->created_at?->format('H:i') ?? 'N/A' }} </p>
								</div>
							</div>
						</div>
						<div class="row border-bottom mb-3">
							<div class="col-md-5">
								
								<div>
									<h4 class="mb-1">{{ $product->name }}</h4>
									<p class="mb-1">Phone : <span class="text-dark">{{ $product->category->name ?? 'N/A' }}</span></p>
									<p class="mb-1">Email : <span class="text-dark">{{ $product->subcategory?->name ?? 'N/A' }}</span></p>
									<p>Phone : <span class="text-dark">{{ $product->supplier->name ?? 'N/A' }}</span></p>
								</div>
							</div>
							<div class="col-md-5">
								
								<div>
									
									
							</div>
							<div class="col-md-2">
								<div class="mb-3">
									<p class="mb-1">Phone : <span class="text-dark">{{ $product->purchasePrice }}</span></p>
									<p class="mb-1">Email : <span class="text-dark">{{ $product->sellingPrice }}</span></p>
									<p>Phone : <span class="text-dark">{{ $product->quantity }}</span></p>
								</div>
								</div>
							</div>
						</div>
						<div>
@endsection
