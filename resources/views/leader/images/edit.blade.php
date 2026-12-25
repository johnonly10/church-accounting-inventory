@extends('layouts.leader')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Edit Image" active="Edit Images" :home-route="route('leader.images.index')" home="Images" />

        <x-white-card title="Edit Image" :back-route="route('leader.images.index')">
            <form action="{{ route('leader.images.update', $image->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-lg-6">
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Type <span class="text-danger">*</span></label>
                            <select name="type" class="form-control form-select @error('type') is-invalid @enderror"
                                id="imageType">
                                <option value="" disabled>-- Select Type --</option>
                                <option value="logo" {{ old('type', $image->type) === 'logo' ? 'selected' : '' }}>Logo
                                </option>
                                <option value="background"
                                    {{ old('type', $image->type) === 'background' ? 'selected' : '' }}>Background</option>
                                <option value="background_2"
                                    {{ old('type', $image->type) === 'background_2' ? 'selected' : '' }}>Background 2
                                </option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $image->name) }}"
                                class="form-control @error('name') is-invalid @enderror" placeholder="e.g., Company Logo">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold d-block">Image File</label>

                            <div class="position-relative">
                                <button type="button" class="btn btn-outline-primary w-100" id="uploadBtn">
                                    <i class="bi bi-cloud-upload me-2"></i>
                                    <span id="uploadBtnText">Choose Image File</span>
                                </button>

                                <input type="file" name="path"
                                    class="position-absolute top-0 start-0 w-100 h-100 opacity-0 @error('path') is-invalid @enderror"
                                    id="imageInput" style="cursor:pointer;">
                            </div>

                            <small class="text-muted d-block mt-2">
                                <i class="bi bi-info-circle me-1"></i>
                                Supported formats: JPG, PNG, GIF, WEBP. Max size: 2MB
                            </small>

                            @error('path')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1"
                                    id="is_active" role="switch"
                                    {{ old('is_active', $image->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold" for="is_active">
                                    Set as Active
                                </label>
                            </div>
                            <small class="text-muted ms-4">
                                Active images will be displayed on the website
                            </small>
                            @error('is_active')
                                <div class="text-danger small ms-4">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="mb-4">
                            <label class="form-label fw-semibold d-block">Preview</label>

                            <div class="border rounded-3 bg-light position-relative overflow-hidden"
                                style="min-height: 300px; max-height: 400px;" id="previewContainer">

                                <div class="d-flex flex-column align-items-center justify-content-center h-100 p-5 {{ $image->path ? 'd-none' : '' }}"
                                    id="emptyState" style="min-height: 300px;">
                                    <i class="bi bi-image text-muted" style="font-size: 4rem;"></i>
                                    <p class="text-muted mt-3 mb-0">No image selected</p>
                                    <small class="text-muted">Upload an image to see preview</small>
                                </div>

                                <div class="{{ $image->path ? '' : 'd-none' }} w-100 h-100 position-relative"
                                    id="imagePreview">
                                    @php
                                        $src = str_starts_with($image->path, 'Images/')
                                            ? asset($image->path)
                                            : asset('Images/' . ltrim($image->path, '/'));
                                    @endphp

                                    <img src="{{ $src }}" alt="Preview" id="previewImg"
                                        class="img-fluid w-100 h-100" style="object-fit: contain; max-height: 400px;">

                                    <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 m-2"
                                        id="removeImageBtn" title="Remove image">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="mt-3 {{ $image->path ? '' : 'd-none' }}" id="imageDetails">
                                <small class="text-muted d-block">
                                    <strong>Current:</strong>
                                    <span id="currentPath">{{ $image->path }}</span>
                                </small>
                                <small class="text-muted d-block">
                                    <strong>Filename:</strong> <span id="fileName"></span>
                                </small>
                                <small class="text-muted d-block">
                                    <strong>Size:</strong> <span id="fileSize"></span>
                                </small>
                                <small class="text-muted d-block">
                                    <strong>Dimensions:</strong> <span id="fileDimensions"></span>
                                </small>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 mt-3">
                        <x-buttons.form-action primaryTitle="Update Image" primaryId="updateImagesBtn" :cancel-route="route('leader.images.index')" />
                    </div>

                    <x-sweet-alert entity="Images" />
                </div>
            </form>
        </x-white-card>
    </div>

    @push('scripts')
        <script src="{{ asset('js/leader/image-upload.js') }}?v={{ @filemtime(public_path('js/leader/image-upload.js')) }}"></script>
    @endpush
@endsection
