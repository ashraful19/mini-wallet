@extends('layouts.guest')

@section('content')
<register-form 
    :errors='@json($errors->all())'
    old-name="{{ old('name') }}"
    old-email="{{ old('email') }}"
></register-form>
@endsection

