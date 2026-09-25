@extends('layouts.security')
@section('content')

<h1 class="page-title">
<i class="bi bi-shield-exclamation"></i>
Create Security Alert
</h1>

<div class="card p-4">

<form method="POST" action="{{ route('security.store.alert') }}">

@csrf

<label class="text-dark">
Employee
</label>

<select name="employee_id" 
class="form-control mb-3">

@foreach($employees as $employee)

<option value="{{ $employee->id }}">

{{ $employee->name }}

</option>

@endforeach

</select>

<label class="text-dark">
Alert Type
</label>


<input type="text"
name="alert_type"
class="form-control mb-3"
placeholder="Example: Multiple Failed Login">


<label class="text-dark">
Description
</label>


<textarea
name="description"
class="form-control mb-3"
rows="4"
placeholder="Describe suspicious activity">

</textarea>




<label class="text-dark">
Risk Level
</label>


<select name="sensitivity_level"
class="form-control mb-3">


<option value="Low">
Low
</option>


<option value="Medium">
Medium
</option>


<option value="High">
High
</option>


</select>

<button class="btn btn-danger">

<i class="bi bi-send"></i>

Send Alert

</button>



</form>

</div>

@endsection