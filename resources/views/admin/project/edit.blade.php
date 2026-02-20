@extends("admin.layouts.master")
@section("title", "Edit Project")
@section("content")
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Project</h1>
        <a href="{{ route('admin.projects.index') }}"
           class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
           <i class="fas fa-eye fa-sm text-white-50"></i> Projects
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="m-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session()->has("success"))
        <div class="alert alert-success">{{ session("success") }}</div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('admin.projects.update', $project->id) }}" method="post" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Title -->
                <div class="form-group row">
                    <label for="title" class="col-sm-3 col-form-label text-right font-weight-bold">Title *</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" id="title" name="title"
                               value="{{ old('title', $project->title) }}" autofocus>
                    </div>
                </div>

                <!-- Client -->
                <div class="form-group row">
                    <label for="client" class="col-sm-3 col-form-label text-right font-weight-bold">Client *</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" id="client" name="client"
                               value="{{ old('client', $project->client) }}">
                    </div>
                </div>

                <!-- Branding -->
                <div class="form-group row">
                    <label for="branding" class="col-sm-3 col-form-label text-right font-weight-bold">Branding *</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" id="branding" name="branding"
                               value="{{ old('branding', $project->branding) }}">
                    </div>
                </div>

                <!-- Date -->
                <div class="form-group row">
                    <label for="date" class="col-sm-3 col-form-label text-right font-weight-bold">Date *</label>
                    <div class="col-sm-6">
                        <input type="number" class="form-control" id="date" name="date"
                               value="{{ old('date', $project->date) }}">
                    </div>
                </div>

                <!-- Description -->
                <div class="form-group row">
                    <label for="description" class="col-sm-3 col-form-label text-right font-weight-bold">Description *</label>
                    <div class="col-sm-6">
                        <textarea name="description" id="description" class="form-control">{{ old('description', $project->description) }}</textarea>
                    </div>
                </div>

                <!-- Existing Images with Delete -->
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label text-right font-weight-bold">Existing Images</label>
                    <div class="col-sm-6" id="existing-images">
                        @php
                            $images = json_decode($project->image, true);
                        @endphp
                        @if($images)
                            @foreach($images as $index => $img)
                                <div style="display:inline-block; position:relative; margin:5px;" id="image-{{ $index }}">
                                    <img src="{{ asset('uploads/project/image/'.$img) }}" width="100" height="100">
                                    <button type="button" class="btn btn-sm btn-danger remove-image"
                                            data-index="{{ $index }}" style="position:absolute; top:0; right:0;">X</button>
                                </div>
                            @endforeach
                        @else
                            <span>No images uploaded</span>
                        @endif
                    </div>
                </div>

                <!-- Upload New Images -->
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label text-right font-weight-bold">Add Images</label>
                    <div class="col-sm-6">
                        <input type="file" class="form-control" name="images[]" multiple>
                        <small class="text-muted">You can upload multiple images</small>
                    </div>
                </div>

                <!-- Status -->
                <div class="form-group row">
                    <label for="status" class="col-sm-3 col-form-label text-right font-weight-bold">Status</label>
                    <div class="col-sm-6">
                        <select name="status" id="status" class="form-control">
                            <option value="1" {{ $project->status ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ !$project->status ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>

                <!-- Submit -->
                <div class="form-group row">
                    <div class="offset-3 col-sm-6">
                        <button type="submit" class="btn btn-primary">Update Project</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push("scripts")
<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.2/tinymce.min.js" referrerpolicy="origin"></script>
<script>
tinymce.init({
    selector: '#description',
    height: 300,
    plugins: 'advlist autolink lists link image charmap print preview anchor',
    toolbar: 'undo redo | formatselect | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | image link',
    menubar: false,
});

// Delete existing image
document.addEventListener('DOMContentLoaded', function () {
    const token = '{{ csrf_token() }}';

    document.querySelectorAll('.remove-image').forEach(function(button) {
        button.addEventListener('click', function() {
            const index = this.dataset.index;

            if(!confirm('Are you sure you want to delete this image?')) return;

            fetch("{{ route('admin.projects.delete_image', $project->id) }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                },
                body: JSON.stringify({ index: index })
            })
            .then(res => res.json())
            .then(data => {
                if(data.success){
                    document.getElementById('image-' + index).remove();
                } else {
                    alert('Failed to delete image.');
                }
            })
            .catch(err => alert('Error deleting image.'));
        });
    });
});
</script>
@endpush
