@extends("admin.layouts.master")
@section("title", "Contact Details")

@section("content")
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Contact Details</h1>
        <div>
            <a href="{{ route('admin.contacts.index') }}"
               class="btn btn-sm btn-secondary shadow-sm">
                <i class="fas fa-arrow-left"></i> Back
            </a>

            {{-- <a href="{{ route('admin.contacts.edit', $contact->id) }}"
               class="btn btn-sm btn-primary shadow-sm">
                <i class="fas fa-edit"></i> Edit
            </a> --}}
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card shadow mb-4 border-left-primary">
                <div class="card-body">

                    <!-- Name -->
                    <div class="mb-4">
                        <h6 class="text-primary font-weight-bold">Name</h6>
                        <div class="p-3 bg-light rounded">
                            {{ $contact->name }}
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="mb-4">
                        <h6 class="text-primary font-weight-bold">Email</h6>
                        <div class="p-3 bg-light rounded">
                            <a href="mailto:{{ $contact->email }}">
                                {{ $contact->email }}
                            </a>
                        </div>
                    </div>

                    <!-- Message -->
                    <div class="mb-4">
                        <h6 class="text-primary font-weight-bold">Message</h6>
                        <div class="p-3 bg-light rounded" style="min-height:120px">
                            {!! $contact->massage!!}
                        </div>
                    </div>

                    <!-- Created At -->
                    <div class="mb-2">
                        <small class="text-muted">
                            Submitted on:
                            {{ $contact->created_at->format('d M Y, h:i A') }}
                        </small>
                    </div>

                </div>
            </div>

        </div>
    </div>

</div>
@endsection
