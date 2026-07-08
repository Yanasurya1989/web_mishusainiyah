@extends('layouts.app')

@section('content')
    <div class="container py-4">

        <div class="card shadow-sm">

            <div class="card-header">
                <h5 class="mb-0">Pengaturan Section</h5>
            </div>

            <div class="card-body">

                <ul class="list-group" id="sortable">

                    @foreach ($sections as $section)
                        <li class="list-group-item d-flex justify-content-between align-items-center"
                            data-id="{{ $section->id }}">

                            <div>
                                ☰
                                <strong>{{ $section->name }}</strong>
                            </div>

                            <div class="form-check form-switch">

                                <input class="form-check-input toggle-status" type="checkbox" data-id="{{ $section->id }}"
                                    {{ $section->is_active ? 'checked' : '' }}>

                            </div>

                        </li>
                    @endforeach

                </ul>

            </div>

        </div>

    </div>
@endsection
