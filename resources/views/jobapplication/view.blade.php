@extends('layouts.master')

@section('css')
@endsection

@section('content')
@include('component.alert')

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Job Applications</h5>

        <a href="{{ url('jobapplication/create') }}" class="btn btn-danger" role="button">
            <i class="icon-base bx bx-plus"></i> Create Job Application
        </a>
    </div>

    <div class="table-responsive text-nowrap">
        <table class="table">
            <thead class="table-light">
                <tr>
                    <th>Position</th>
                    <th>Applicant Name</th>
                    <th>Email</th>
                    <th>Contact</th>
                    <th>Expected Salary</th>
                    <th>Cover Letter</th>
                    <th>Resume</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody class="table-border-bottom-0">
                @foreach ($return as $view)
                    <tr>
                        <td><span>{{ $view->job->designation->jobtitle }}</span></td>
                        <td><span>{{ $view->applicant_name }}</span></td>
                        <td><span>{{ $view->email }}</span></td>
                        <td><span>{{ $view->phone }}</span></td>
                        <td><span>{{ $view->expected_salary }}</span></td>
                        <td><span>{{ $view->cover_letter }}</span></td>

                        <td>
                            @if($view->resume)
                                <a href="{{ asset('storage/resumes/' . $view->resume) }}" target="_blank">
                                    Download
                                </a>
                            @else
                                <span>No File</span>
                            @endif
                        </td>

        
                        <td>
                            <form action="{{ url('jobapplication/update/'.$view->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <select name="status" class="form-control" onchange="this.form.submit()">
                                    <option value="pending" {{ $view->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="accepted" {{ $view->status == 'accepted' ? 'selected' : '' }}>Accepted</option>
                                    <option value="rejected" {{ $view->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                </select>
                            </form>
                        </td>

                        <td>
                            <div class="dropdown">
                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                    <i class="bx bx-dots-vertical-rounded"></i>
                                </button>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="{{ url('jobapplication/edit/'.$view->id) }}">
                                        <i class="bx bx-edit-alt me-1"></i> Edit
                                    </a>
                                    <a class="dropdown-item" href="{{ url('jobapplication/delete/'.$view->id) }}">
                                        <i class="bx bx-trash me-1"></i> Delete
                                    </a>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('js')
@endsection
