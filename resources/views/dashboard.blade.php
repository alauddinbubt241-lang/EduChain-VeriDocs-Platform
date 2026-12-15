@extends('layouts.app')
@section('title','Dashboard')
@section('content')
<div class="card"><h1>Welcome, {{ auth()->user()->name }}</h1><p class="muted">Role: {{ ucfirst(auth()->user()->role) }}</p>
@if(auth()->user()->role === 'student')
<h2>Apply for Academic Document</h2>
<form method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data">@csrf
<label>Application Type</label>
<select name="application_type" required>
<option value="">Select document type</option>
@foreach(['Academic Transcript','Original Certificate','Provisional Certificate','Testimonial','Enrollment Certificate','Migration Certificate','Student ID Card','Character Certificate','Name Correction','Duplicate Certificate','Result Correction'] as $type)
<option value="{{ $type }}" @selected(old('application_type') === $type)>{{ $type }}</option>
@endforeach
</select>
<label>Additional title/details (optional)</label><input name="title" value="{{ old('title') }}" maxlength="160" placeholder="e.g. Transcript for Fall 2026">
<label>Upload supporting file (PDF/JPG/PNG, max 5 MB)</label><input type="file" name="document" accept=".pdf,.jpg,.jpeg,.png" required>
<button>Submit Application</button></form>
@endif
</div>
@if(auth()->user()->role !== 'student')
<div class="card"><h2>Overview</h2><p>Waiting for Teacher: <strong>{{ \App\Models\Document::where('status','pending')->count() }}</strong> · Waiting for Registrar: <strong>{{ \App\Models\Document::where('status','teacher_verified')->count() }}</strong> @if(!is_null($userCount)) · Total users: <strong>{{ $userCount }}</strong>@endif</p></div>
@endif
<div class="card"><h2>{{ auth()->user()->role === 'student' ? 'My Applications' : 'Submitted Applications' }}</h2>
@if($documents->isEmpty())<p class="muted">No applications found.</p>@else
<div style="overflow-x:auto"><table><thead><tr><th>Application</th><th>Student</th><th>Status</th><th>Actions</th></tr></thead><tbody>
@foreach($documents as $doc)<tr>
<td>{{ $doc->application_type ?: $doc->title }}<br><small>{{ $doc->title }}</small></td><td>{{ $doc->user->name ?? '—' }}</td>
<td>{{ ['pending'=>'Waiting for Teacher','teacher_verified'=>'Waiting for Registrar','approved'=>'Approved / Issued','rejected'=>'Rejected'][$doc->status] ?? ucfirst($doc->status) }}</td>
<td><a class="btn secondary" href="{{ route('documents.download',$doc) }}">View file</a>
@if($doc->status === 'approved')<a class="btn" href="{{ route('certificates.download',$doc) }}">Certificate PDF</a> <a href="{{ route('certificates.verify',$doc->verification_code) }}">Verify</a>@endif
@if(auth()->user()->role === 'teacher' && $doc->status === 'pending')
<form method="POST" action="{{ route('documents.review',$doc) }}" style="display:inline">@csrf<input type="hidden" name="decision" value="teacher_approved"><button>Verify & Forward</button></form>
<form method="POST" action="{{ route('documents.review',$doc) }}" style="display:inline">@csrf<input type="hidden" name="decision" value="rejected"><button class="danger">Reject</button></form>
@endif
@if(auth()->user()->role === 'admin' && $doc->status === 'teacher_verified')
<form method="POST" action="{{ route('documents.review',$doc) }}" style="display:inline">@csrf<input type="hidden" name="decision" value="approved"><button>Final Approve & Issue</button></form>
<form method="POST" action="{{ route('documents.review',$doc) }}" style="display:inline">@csrf<input type="hidden" name="decision" value="rejected"><button class="danger">Reject</button></form>
@endif
</td></tr>@endforeach
</tbody></table></div>@endif
</div>
@if(auth()->user()->role === 'admin')
<div class="card"><h2>Recent Activity</h2><div style="overflow-x:auto"><table><tr><th>User</th><th>Event</th><th>Description</th><th>Time</th></tr>
@foreach($logs as $log)<tr><td>{{ $log->user->name ?? 'Guest' }}</td><td>{{ $log->event }}</td><td>{{ $log->description }}</td><td>{{ $log->created_at }}</td></tr>@endforeach
</table></div></div>
@endif
@endsection
