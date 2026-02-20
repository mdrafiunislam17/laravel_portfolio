@extends("admin.layouts.master")
@section("title", "Edit Contact")

@section("content")
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Contact</h1>
        <a href="{{ route('admin.contacts.index') }}"
           class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-eye fa-sm text-white-50"></i> Contact
        </a>
    </div>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
            <ul class="m-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Success --}}
    @if (session()->has("success"))
        <div class="alert alert-success">
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
            {{ session("success") }}
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-body">

            <form action="{{ route('admin.contacts.update', $contact->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                {{-- Name --}}
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label text-right font-weight-bold">
                        Name *
                    </label>
                    <div class="col-sm-6">
                        <input type="text"
                               name="name"
                               class="form-control"
                               value="{{ old('name', $contact->name) }}">
                    </div>
                </div>

                {{-- Email --}}
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label text-right font-weight-bold">
                        Email *
                    </label>
                    <div class="col-sm-6">
                        <input type="email"
                               name="email"
                               class="form-control"
                               value="{{ old('email', $contact->email) }}">
                    </div>
                </div>

                {{-- Message --}}
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label text-right font-weight-bold">
                        Message *
                    </label>
                    <div class="col-sm-6">
                        <textarea name="massage"
                                  id="massage"
                                  class="form-control">{{ old('massage', $contact->massage) }}</textarea>
                    </div>
                </div>

                {{-- Submit --}}
                <div class="form-group row">
                    <div class="offset-3 col-sm-6">
                        <button type="submit" class="btn btn-primary">
                            Update
                        </button>
                    </div>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection


@push("scripts")
<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.2/tinymce.min.js"></script>
<script>
    tinymce.init({
        selector: '#massage',
        height: 300,
        menubar: false
    });
</script>
@endpush
