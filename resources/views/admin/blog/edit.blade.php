@extends("admin.layouts.master")
@section("title", "Edit Blog")

@section("content")
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Blog</h1>
        <a href="{{ route('admin.blogs.index') }}"
           class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-eye fa-sm text-white-50"></i> Blogs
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

            <form action="{{ route('admin.blogs.update', $blog->id) }}"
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
                               value="{{ old('title', $blog->title) }}">
                    </div>
                </div>

                {{-- Image --}}
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label text-right font-weight-bold">
                        Image
                    </label>
                    <div class="col-sm-6">
                        <input type="file" name="image" class="form-control">

                        @if($blog->image)
                            <div class="mt-2">
                                <img src="{{ asset('uploads/blog/image/'.$blog->image) }}"
                                     width="120">
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Posted By --}}
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label text-right font-weight-bold">
                        Posted By *
                    </label>
                    <div class="col-sm-6">
                        <input type="text"
                               name="posted_by"
                               class="form-control"
                               value="{{ old('posted_by', $blog->posted_by) }}">
                    </div>
                </div>

                {{-- Posted On --}}
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label text-right font-weight-bold">
                        Posted On *
                    </label>
                    <div class="col-sm-6">
                        <input type="datetime-local"
                               name="posted_on"
                               class="form-control"
                               value="{{ old('posted_on', \Carbon\Carbon::parse($blog->posted_on)->format('Y-m-d\TH:i')) }}">
                    </div>
                </div>

                {{-- Short Detail --}}
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label text-right font-weight-bold">
                        Short Detail *
                    </label>
                    <div class="col-sm-6">
                        <textarea name="short_detail"
                                  class="form-control"
                                  style="height:160px">{{ old('short_detail', $blog->short_detail) }}</textarea>
                    </div>
                </div>

                {{-- Detail --}}
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label text-right font-weight-bold">
                        Detail *
                    </label>
                    <div class="col-sm-6">
                        <textarea name="detail"
                                  id="detail"
                                  class="form-control">{{ old('detail', $blog->detail) }}</textarea>
                    </div>
                </div>

                {{-- Status --}}
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label text-right font-weight-bold">
                        Status
                    </label>
                    <div class="col-sm-6">
                        <select name="status" class="form-control">
                            <option value="1" {{ $blog->status == 1 ? 'selected' : '' }}>
                                Active
                            </option>
                            <option value="0" {{ $blog->status == 0 ? 'selected' : '' }}>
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
        selector: '#detail',
        height: 300,
        plugins: 'advlist autolink lists link image charmap preview anchor',
        toolbar: 'undo redo | formatselect | bold italic | alignleft aligncenter alignright | bullist numlist | image link',
        menubar: false,
    });
</script>
@endpush
