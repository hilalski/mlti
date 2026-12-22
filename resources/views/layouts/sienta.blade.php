{{-- Kerangka SIENTA: memakai layout dasar yang sama dengan MLTI, tetapi dengan merek & menu sendiri. --}}
@extends('layouts.app')

@section('description', 'SIENTA - Sistem Inventori ATK BPS Provinsi Jambi')

@section('brand')
    <a href="{{ route('sienta.create') }}" class="logo d-none d-xl-flex align-items-center">
      @include('sienta._brand')
    </a>
@endsection

@section('sidebar')
  @include('sienta._sidebar')
@endsection
