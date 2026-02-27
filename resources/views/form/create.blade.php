@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Create Record</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('form.store') }}" method="POST">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter full name" value="{{ old('name') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Age</label>
                            <input type="number" name="age" id="ageInput" class="form-control" placeholder="Enter age" value="{{ old('age') }}">
                        </div>
                    </div>

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="Enter email" value="{{ old('email') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Date of Birth</label>
                            <input type="date" name="dob" class="form-control" value="{{ old('dob') }}">
                        </div>
                    </div>

                    <div class="row">


                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Mobile</label>
                            <input type="text" name="mobile" class="form-control" placeholder="Enter mobile number" value="{{ old('mobile') }}">
                        </div>

                        <div class="col-md-6 mb-3 d-none" id="marriedField">
                            <label class="form-label fw-semibold">Married Status</label>
                            <select name="married_status" class="form-select">
                                <option value="">-- Select --</option>
                                <option value="single">Single</option>
                                <option value="married">Married</option>
                                <option value="divorced">Divorced</option>
                                <option value="widowed">Widowed</option>
                            </select>
                        </div>
                    </div>

                    <div class="sm">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>

                </form>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">All Records</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover mb-0">
                        <thead class="table-success">
                            <tr>
                                <th>Unique ID</th>
                                <th>Name</th>
                                <th>Age</th>
                                <th>DOB</th>
                                <th>Email</th>
                                <th>Mobile</th>
                                <th>Married Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($records as $post)
                            <tr>
                                <td><span class="text">{{ $post['unique_id'] }}</span></td>
                                <td>{{ $post['name'] }}</td>
                                <td>{{ $post['age'] }}</td>
                                <td>{{ \Carbon\Carbon::parse($post['dob'])->format('d M Y') }}</td>
                                <td>{{ $post['email'] }}</td>
                                <td>{{ $post['mobile'] }}</td>
                                <td>
                                    @if($post['married_status'])
                                    <span class="text">{{ ucfirst($post['married_status']) }}</span>
                                    @else
                                    <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-3">No records yet</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    document.getElementById('ageInput').addEventListener('input', function() {
        const marriedField = document.getElementById('marriedField');
        if (this.value > 18) {
            marriedField.classList.remove('d-none');
        } else {
            marriedField.classList.add('d-none');
        }
    });

    // Check on page load if age is already filled (for old input)
    window.addEventListener('DOMContentLoaded', function() {
        const ageInput = document.getElementById('ageInput');
        if (ageInput.value > 18) {
            document.getElementById('marriedField').classList.remove('d-none');
        }
    });
</script>
@endsection