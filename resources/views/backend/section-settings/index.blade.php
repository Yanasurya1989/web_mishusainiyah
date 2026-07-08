@extends('layouts.app')

@section('content')
    <div class="container py-4">

        <div class="row justify-content-center">

            <div class="col-lg-8">

                <div class="card border-0 shadow">

                    <div class="card-header bg-white">

                        <h4 class="mb-0">
                            Pengaturan Section
                        </h4>

                        <small class="text-muted">
                            Drag & Drop untuk mengubah urutan halaman.
                        </small>

                    </div>

                    <div class="card-body p-0">

                        <ul class="list-group list-group-flush" id="sortable">

                            @foreach ($sections as $section)
                                <li class="list-group-item py-3" data-id="{{ $section->id }}">

                                    <div class="d-flex align-items-center justify-content-between">

                                        <div class="d-flex align-items-center">

                                            <span class="fs-4 me-3 text-secondary handle">
                                                ☰
                                            </span>

                                            <div>

                                                <h6 class="mb-1">
                                                    {{ $section->name }}
                                                </h6>

                                                <small class="text-muted">
                                                    partials/{{ $section->partial }}.blade.php
                                                </small>

                                            </div>

                                        </div>

                                        <div>

                                            <div class="form-check form-switch">

                                                <input class="form-check-input toggle-status" type="checkbox"
                                                    data-id="{{ $section->id }}"
                                                    {{ $section->is_active ? 'checked' : '' }}>

                                            </div>

                                        </div>

                                    </div>

                                </li>
                            @endforeach

                        </ul>

                    </div>

                </div>

            </div>

        </div>

    </div>
@endsection


@push('scripts')
    <script>
        new Sortable(document.getElementById('sortable'), {

            animation: 200,

            handle: '.handle',

            ghostClass: 'bg-light',

            onEnd: function() {

                let sections = [];

                document.querySelectorAll('#sortable li').forEach((item, index) => {

                    sections.push({

                        id: item.dataset.id,

                        order: index + 1

                    });

                });

                fetch("{{ route('backend.section-settings.update-order') }}", {

                    method: "POST",

                    headers: {

                        "Content-Type": "application/json",

                        "X-CSRF-TOKEN": "{{ csrf_token() }}"

                    },

                    body: JSON.stringify({

                        sections: sections

                    })

                });

            }

        });



        document.querySelectorAll('.toggle-status').forEach(item => {

            item.addEventListener('change', function() {

                fetch('/backend/section-settings/' + this.dataset.id + '/toggle', {

                    method: 'PATCH',

                    headers: {

                        'Content-Type': 'application/json',

                        'X-CSRF-TOKEN': '{{ csrf_token() }}'

                    }

                });

            });

        });
    </script>
@endpush
