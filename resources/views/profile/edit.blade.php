@extends('layouts.master')


@section('css')
<style>
    .position-relative .bx-camera {
        color: blue;
        opacity: 0.7;
    }

    .position-relative:hover .bx-camera {
        opacity: 1;
        color: #dc3545;
    }
</style>




@endsection

@section('content')

@include('component.alert')

    <div class="alert alert-dark mt-2" role="alert">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/profile') }}">My Profile</a></li>
                <li class="breadcrumb-item"><a href="{{ url('/employee/create') }}">Add Employee</a></li>
                <li class="breadcrumb-item"><a href="{{ url('/employee/view') }}">Employees</a></li>
            </ol>
        </nav>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="fs-4">Profile</h5>
                  </div>

                    <!-- Profile Image Upload -->
                   

                <div class="card-body">
                    
                    <!-- Profile Update Section -->
                    <h5 class="card-header">Update Personal Information</h5>

                        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
<!-- Profile Image Upload -->
<div class="d-flex justify-content-center mt-4 mb-4">
    <label class="position-relative d-block" style="cursor: pointer;" id="profileImageLabel">
        @if (auth()->user()->profile_image)
            <img src="{{ asset('storage/' . auth()->user()->profile_image) }}"
                 class="rounded-circle border border-2"
                 id="profile_image_preview"
                 style="width: 120px; height: 120px; object-fit: cover;">
        @else
            <div class="rounded-circle border border-2 bg-black"
                 id="profile_image_preview"
                 style="width: 120px; height: 120px;"></div>
        @endif

        <span id="camera_icon" class="position-absolute bottom-0 end-0 bg-white rounded-circle d-flex align-items-center justify-content-center shadow"
              style="width: 32px; height: 32px; cursor: pointer;">
            <i class="bx bx-camera" style="font-size: 18px;"></i>
        </span>
    </label>
    <input type="file" name="profile_image" id="profile_image_input" class="d-none" accept="image/*">
</div>


<!-- Image Modal -->
<div class="modal fade" id="imageLightbox" tabindex="-1" aria-labelledby="imageLightboxLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-body text-center position-relative">
                <button type="button" class="btn-close position-absolute top-0 end-0 m-2"
                        data-bs-dismiss="modal" aria-label="Close"></button>
                <img src="{{ auth()->user()->profile_image ? asset('storage/' . auth()->user()->profile_image) : asset('assets/img/avatars/1.png') }}"
                     id="modalProfileImage"
                     class="img-fluid rounded"
                     style="max-height: 100vh; max-width: 90%; object-fit: contain;"
>
            </div>
        </div>
    </div>
</div>





    <!-- Your existing name and email inputs here -->


                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3  mt-4">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" name="name" class="form-control" value="{{ old('name', auth()->user()->name) }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3 mt-4">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" value="{{ old('email', auth()->user()->email) }}" required>
                                </div>
                            </div>

        


                        </div>
                        <div class="row">
                            <div class="col-12 text-center mt-5">
                                <button type="submit" class="btn btn-primary">Update Profile</button>
                            </div>
                        </div>
                    </form>

                    

                    <!-- Password Update Section -->
                    <h5 class="card-header">Update Password</h5>
                    <form action="{{ route('profile.updatePassword') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="current_password" class="form-label">Current Password</label>
                                    <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                                    @error('current_password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="new_password" class="form-label">New Password</label>
                                    <input type="password" name="new_password" class="form-control @error('new_password') is-invalid @enderror" required>
                                    @error('new_password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="new_password_confirmation" class="form-label">Confirm Password</label>
                                    <input type="password" name="new_password_confirmation" class="form-control @error('new_password_confirmation') is-invalid @enderror" required>
                                    @error('new_password_confirmation')
                                        <div class="invalid-feedback">Passwords do not match.</div>
                                    @enderror
                                </div>
                            </div>
                            
                        </div>
                        <div class="text-center mt-5">
                            <button type="submit" class="btn btn-danger">Update Password</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('js')
<script>
    const preview = document.getElementById('profile_image_preview');
    const input = document.getElementById('profile_image_input');
    const modalImage = document.getElementById('modalProfileImage');
    const cameraIcon = document.getElementById('camera_icon');
    const profileLabel = document.getElementById('profileImageLabel');

    // Open modal on image click (but not if camera icon is clicked)
    profileLabel.addEventListener('click', function (e) {
        if (e.target.closest('#camera_icon')) return; // Skip if camera icon
        modalImage.src = preview.src;
        new bootstrap.Modal(document.getElementById('imageLightbox')).show();
    });

    // Click camera icon to open file input
    cameraIcon.addEventListener('click', function (e) {
        e.stopPropagation();
        input.click();
    });

    // Preview image after file selection
    input.addEventListener('change', function (event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                preview.src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    });
</script>


@endsection
