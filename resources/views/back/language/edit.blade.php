@extends('master.back')

@section('content')

    <div class="container-fluid">

        <!-- Page Heading -->
        <div class="card mb-4 shadow-sm border-0">
            <div class="card-body">
                <div class="d-sm-flex align-items-center justify-content-between">
                    <h3 class=" mb-0 bc-title text-uppercase font-weight-bold text-primary"><i class="fas fa-language mr-2"></i> {{ __('Translation Manager') }}</h3>
                    <a class="btn btn-primary btn-sm rounded-pill font-weight-bold px-4" href="{{route('back.language.index')}}">
                        <i class="fas fa-chevron-left mr-1"></i> {{ __('Back to List') }}
                    </a>
                </div>
            </div>
        </div>

        <!-- Sticky Language Selector -->
        <div class="row mb-4">
            <div class="col-xl-12 col-lg-12">
                <div class="card shadow-sm border-left-primary h-100 py-2">
                    <div class="card-body d-flex flex-column flex-md-row align-items-center justify-content-between">
                        <div class="mb-3 mb-md-0">
                            <h5 class="m-0 font-weight-bold text-dark">{{ __('Language Workspace') }}</h5>
                            <p class="text-muted small mb-0">{{ __('Select the language you want to translate to, and effortlessly search or update words.') }}</p>
                        </div>
                        <div style="min-width: 250px;">
                            <label class="small font-weight-bold text-muted mb-1">{{ __('Switch Language:') }}</label>
                            <select id="lang-switcher" class="form-control form-control-sm font-weight-bold border-primary shadow-sm" onchange="window.location.href=this.value" style="font-size:1.1rem; border-radius: 8px;">
                                @foreach(\App\Models\Language::all() as $l)
                                    <option value="{{ route('back.language.edit', $l->id) }}" {{ $data->id == $l->id ? 'selected' : '' }}>
                                        🌍 {{ $l->language }} ({{ $l->type == 'Website' ? __('Store') : __('Admin Panel') }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Row -->
        <div class="row">
            <div class="col-xl-12 col-lg-12">
                <form class="geniusform" action="{{route('back.language.update', $data->id)}}" method="POST" enctype="multipart/form-data">
                    @include('alerts.alerts')
                    @csrf
                    @method('PUT')
                    
                    <!-- Preserved original input so Controller works perfectly -->
                    <input type="hidden" name="language" value="{{$data->language}}">

                    <div class="card shadow mb-4 border-0" style="border-radius: 12px; overflow: hidden;">
                        
                        <!-- Sticky Header with Actions -->
                        <div class="card-header py-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center sticky-top bg-white border-bottom border-light" style="top: 70px; z-index: 100;">
                            <h6 class="m-0 font-weight-bold text-dark mb-3 mb-md-0" style="font-size: 1.1rem;">
                                {{__('Translating Words into')}} : <span class="badge badge-success px-3 py-2 shadow-sm" style="font-size: 14px;">{{$data->language}}</span>
                            </h6>
                            <div class="d-flex flex-column flex-sm-row align-items-center">
                                <a href="{{ route('back.language.sync', $data->id) }}" class="btn btn-info font-weight-bold shadow-sm rounded-pill px-4 mr-0 mr-sm-2 mb-2 mb-sm-0" onclick="alert('{{ __('ستتم الآن مزامنة الكلمات المفقودة من اللغة الإنجليزية الأساسية بدون حذف ترجماتك الحالية.') }}')">
                                    <i class="fas fa-sync-alt mr-1"></i> {{__('Sync Missing Words')}}
                                </a>
                                <div class="search-container mr-sm-3 mb-2 mb-sm-0">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-light border-0"><i class="fas fa-search text-muted"></i></span>
                                        </div>
                                        <input type="text" id="languageSearch" class="form-control border-light bg-light"
                                            placeholder="{{ __('Quick search for a word...') }}" style="width: 250px; border-radius: 0 8px 8px 0;">
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-secondary font-weight-bold shadow-sm rounded-pill px-4">
                                    <i class="fas fa-save mr-1"></i> {{__('Save Changes')}}
                                </button>
                            </div>
                        </div>

                        <!-- Translation Editor -->
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0" id="languageTable">
                                    <thead class="bg-primary text-white">
                                        <tr>
                                            <th class="py-3 px-4 border-0" style="width: 45%;">{{ __('Original Word (English Base)') }}</th>
                                            <th class="py-3 px-4 border-0" style="width: 45%;">{{ __('Translation') }} ({{ $data->language }})</th>
                                            <th class="py-3 px-4 border-0 text-center" style="width: 10%;">{{ __('Remove') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody class="new-field">
                                        @foreach($lang as $key => $val)
                                            <tr class="transition-hover">
                                                <td class="p-3 bg-light border-bottom border-white">
                                                    <input type="text" class="form-control text-muted border-0 bg-transparent font-weight-bold" readonly name="keys[]"
                                                        value="{{ $key }}" title="{{ $key }}">
                                                </td>
                                                <td class="p-3 border-bottom border-light">
                                                    <!-- dir="auto" ensures Arabic typing automatically aligns RTL -->
                                                    <input type="text" class="form-control border-primary shadow-inner" style="border-width: 1px; border-radius: 6px;" name="values[]" value="{{ $val }}" dir="auto">
                                                </td>
                                                <td class="text-center p-3 border-bottom border-light">
                                                    <div class="delete_language_field">
                                                        <button type="button" class="btn btn-danger btn-sm shadow-sm rounded-circle" style="width: 35px; height: 35px;" data-toggle="tooltip" title="{{__('Remove Word')}}"> 
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center p-4 bg-light border-top">
                                <button type="button" class="btn btn-primary shadow-sm font-weight-bold rounded-pill px-4 mb-3 mb-sm-0" id="add_more_language">
                                    <i class="fas fa-plus-circle mr-1"> </i> {{__('Add New Keyword')}}
                                </button>
                                <button type="submit" class="btn btn-secondary shadow-sm font-weight-bold rounded-pill px-5 py-2" style="font-size: 1.1rem;">
                                    <i class="fas fa-save mr-2"></i> {{__('Save All Translations')}}
                                </button>
                            </div>

                        </div>
                    </div>
                </form>

            </div>

        </div>

    </div>

    <style>
        .shadow-inner { box-shadow: inset 0 2px 4px rgba(0,0,0,0.04); }
        .transition-hover { transition: background-color 0.2s ease; }
        .transition-hover:hover { background-color: rgba(var(--brand-primary-rgb), 0.02) !important; }
        #languageTable input.form-control:focus {
            box-shadow: 0 0 0 0.2rem rgba(var(--brand-primary-rgb), 0.25);
            border-color: var(--brand-primary);
        }
    </style>

@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // Improved super-fast search checking input values.
        $("#languageSearch").on("keyup", function() {
            var value = $(this).val().toLowerCase();
            $("#languageTable tbody tr").filter(function() {
                // Get the value of the key and value inputs
                var keyStr = $(this).find('input[name="keys[]"]').val() || "";
                var valStr = $(this).find('input[name="values[]"]').val() || "";
                
                var rowText = keyStr.toLowerCase() + " " + valStr.toLowerCase();
                $(this).toggle(rowText.indexOf(value) > -1);
            });
        });

        $('[data-toggle="tooltip"]').tooltip();
    });
</script>
@endsection
