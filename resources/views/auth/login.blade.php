@extends('layouts.guest')

@section('content')
<login-form 
    :errors='@json($errors->all())'
    old-email="{{ old('email') }}"
></login-form>
@endsection

