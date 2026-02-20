@extends("admin.layouts.master")
@section("title", "Resume")
@section("content")
    <div class="container-fluid">
        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Resumes</h1>
            <a href="{{ route("admin.resumes.create") }}"
               class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                    class="fas fa-plus fa-sm text-white-50"></i> Create Resume</a>
        </div>

        @if (session()->has("success"))
            <div class="alert alert-success">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                {{ session("success") }}
            </div>
        @endif

        @if (session()->has("error"))
            <div class="alert alert-danger">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                {{ session("error") }}
            </div>
        @endif

        <div class="card shadow mb-4">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable">
                        <thead>
                        <tr>
                            <th>#SL</th>
                            {{-- <th>Image</th> --}}

                            <th style="width: 100px">Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($resume as $i => $item)
                            <tr>
                                <td>{{ ++$i }}</td>
                                {{-- <td><img src="{{ asset('uploads/pdf/' . $item->pdf) }}" width="100" alt=""></td> --}}

                                <td>
                                    <a href="{{ asset('uploads/pdf/' . $item->pdf) }}" class="btn btn-sm" target="_blank"><i class="fa fa-eye"></i></a>
                                    {{-- <a href="{{ route("admin.resumes.show", $item->id) }}" class="btn btn-sm"><i
                                            class="fa fa-eye"></i></a> --}}
                                    <a href="{{ route("admin.resumes.edit", $item->id) }}" class="btn btn-sm"><i
                                            class="fa fa-edit"></i></a>
                                    <form action="{{ route("admin.resumes.destroy", $item->id) }}" method="post" class="d-inline">
                                        @csrf
                                        @method("DELETE")
                                        <button class="btn btn-sm" onclick="return confirm('Are you sure to delete?')"><i class="fa fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
