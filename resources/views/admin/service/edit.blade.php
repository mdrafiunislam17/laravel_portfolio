@extends("admin.layouts.master")
@section("title", "Edit Service")

@section("content")
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Service</h1>
        <a href="{{ route('admin.services.index') }}"
           class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-eye fa-sm text-white-50"></i> Service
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

    {{-- Success Message --}}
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

            <form action="{{ route('admin.services.update', $service->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                {{-- Title --}}
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label text-right font-weight-bold">
                        Title *
                    </label>
                    <div class="col-sm-6">
                        <input type="text"
                               name="title"
                               class="form-control"
                               value="{{ old('title', $service->title) }}">
                    </div>
                </div>

                {{-- Image --}}
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label text-right font-weight-bold">
                        Image
                    </label>
                    <div class="col-sm-6">
                        <input type="file" name="image" class="form-control">

                        {{-- Current Image --}}
                        @if($service->image)
                            <div class="mt-2">
                                <img src="{{ asset('uploads/service/image/'.$service->image) }}"
                                     width="120">
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Description --}}
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label text-right font-weight-bold">
                        Description *
                    </label>
                    <div class="col-sm-6">
                        <textarea name="description"
                                  id="description"
                                  class="form-control">
                            {{ old('description', $service->description) }}
                        </textarea>
                    </div>
                </div>

                {{-- Status --}}
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label text-right font-weight-bold">
                        Status
                    </label>
                    <div class="col-sm-6">
                        <select name="status" class="form-control">
                            <option value="1" {{ $service->status == 1 ? 'selected' : '' }}>
                                Active
                            </option>
                            <option value="0" {{ $service->status == 0 ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>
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
        selector: '#description',
        height: 300,
        plugins: 'advlist autolink lists link image charmap preview anchor',
        toolbar: 'undo redo | formatselect | bold italic | alignleft aligncenter alignright | bullist numlist | image link',
        menubar: false,
    });
</script>
@endpush
