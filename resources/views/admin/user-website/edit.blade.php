@extends('layouts.app')

@section('header-title', $isAdmin ? __('Edit Website: :name', ['name' => $user->name]) : __('My Website'))
@section('header-subtitle', __('Customize your public landing page content.'))

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ $isAdmin ? route('admin.website.update', $user->id) : route('admin.website.my.update') }}"
        method="POST" id="websiteSettingsForm" enctype="multipart/form-data">
        @csrf

        <div class="row g-4">

            {{-- ─── Left Column ── --}}
            <div class="col-lg-8">

                {{-- Site Settings --}}
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white py-3">
                        <h5 class="card-title m-0 text-white"><i class="bi bi-gear me-2"></i>Site Settings</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Username (URL Slug) <span
                                        class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text text-muted">{{ url('/') }}/</span>
                                    <input type="text" name="username"
                                        class="form-control @error('username') is-invalid @enderror"
                                        value="{{ old('username', $user->username) }}" placeholder="e.g. nayan-prajapati">
                                    @error('username')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <small class="text-muted">Only letters, numbers, hyphens. Used in public URL.</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Theme Color</label>
                                <div class="input-group">
                                    <input type="color" name="primary_color" class="form-control form-control-color"
                                        value="{{ old('primary_color', $page->primary_color ?? '#ef7f1a') }}"
                                        style="max-width:60px;">
                                    <input type="text" class="form-control" id="colorHexDisplay"
                                        value="{{ old('primary_color', $page->primary_color ?? '#ef7f1a') }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-semibold">Seller Image</label>
                                <input type="file" name="seller_image" class="form-control" accept="image/*">
                                <small class="text-muted">Upload an image to show in the Hero section. (Recommended: 500x500
                                    pixels / 1:1 Ratio)</small>
                                @if(isset($page) && $page->seller_image)
                                    <div class="mt-2">
                                        <img src="{{ $page->seller_image }}" alt="Seller Image"
                                            style="max-height:100px; border-radius:8px;">
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Website Status</label>
                                @if($isAdmin)
                                    <div class="form-check form-switch mt-2">
                                        <input class="form-check-input" type="checkbox" name="website_active" id="websiteActive"
                                            value="1" {{ $user->website_active ? 'checked' : '' }}>
                                        <label class="form-check-label" for="websiteActive">
                                            Activate public landing page
                                        </label>
                                    </div>
                                @else
                                    <div class="mt-2">
                                        @if($user->website_active)
                                            <span class="badge bg-success p-2"><i class="bi bi-check-circle me-1"></i>Active</span>
                                        @else
                                            <span class="badge bg-secondary p-2"><i
                                                    class="bi bi-dash-circle me-1"></i>Inactive</span>
                                            <div class="text-muted mt-1" style="font-size:0.8rem;"><i
                                                    class="bi bi-info-circle me-1"></i>Contact admin to activate</div>
                                        @endif
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-6">
                                @if($user->username && $user->website_active)
                                    <label class="form-label fw-semibold">Current URL</label>
                                    <div>
                                        <a href="{{ route('user.landing', $user->username) }}" target="_blank"
                                            class="btn btn-sm btn-outline-success">
                                            <i class="bi bi-box-arrow-up-right me-1"></i>Visit Site
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Hero Section --}}
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white py-3">
                        <h5 class="card-title m-0 text-white"><i class="bi bi-stars me-2"></i>Hero Section</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-semibold">Hero Title</label>
                                <input type="text" name="hero_title" class="form-control"
                                    value="{{ old('hero_title', $page->hero_title ?? $user->name) }}"
                                    placeholder="e.g. Fresh Organic Products">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Hero Subtitle</label>
                                <input type="text" name="hero_subtitle" class="form-control"
                                    value="{{ old('hero_subtitle', $page->hero_subtitle ?? 'Quality You Can Trust') }}"
                                    placeholder="e.g. Quality You Can Trust">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Hero Description</label>
                                <textarea name="hero_description" class="form-control" rows="3"
                                    placeholder="A brief description of your business...">{{ old('hero_description', $page->hero_description) }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Button Text</label>
                                <input type="text" name="hero_cta_text" class="form-control"
                                    value="{{ old('hero_cta_text', $page->hero_cta_text ?? 'View My Products') }}"
                                    placeholder="View My Products">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- About Section --}}
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white py-3">
                        <h5 class="card-title m-0 text-white"><i class="bi bi-person-badge me-2"></i>About Section</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-semibold">About Title</label>
                                <input type="text" name="about_title" class="form-control"
                                    value="{{ old('about_title', $page->about_title ?? 'About ' . $user->name) }}"
                                    placeholder="e.g. About Us">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">About Description</label>
                                <textarea name="about_description" class="form-control" rows="5"
                                    placeholder="Tell your story...">{{ old('about_description', $page->about_description) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Stats Section --}}
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white py-3">
                        <h5 class="card-title m-0 text-white"><i class="bi bi-bar-chart me-2"></i>Stats / Highlights</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            @foreach([['1', 'Products', '100+'], ['2', 'Years Experience', '5+'], ['3', 'Happy Customers', '500+']] as [$n, $lbl, $num])
                                <div class="col-md-4">
                                    <div class="border rounded p-3 bg-light">
                                        <label class="form-label fw-semibold small">Stat {{ $n }}</label>
                                        <input type="text" name="stat{{ $n }}_number" class="form-control mb-2"
                                            value="{{ old('stat' . $n . '_number', $page->{'stat' . $n . '_number'} ?? $num) }}"
                                            placeholder="{{ $num }}">
                                        <input type="text" name="stat{{ $n }}_label" class="form-control"
                                            value="{{ old('stat' . $n . '_label', $page->{'stat' . $n . '_label'} ?? $lbl) }}"
                                            placeholder="{{ $lbl }}">
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Contact Section --}}
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white py-3">
                        <h5 class="card-title m-0 text-white"><i class="bi bi-envelope me-2"></i>Contact Section</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-semibold">Contact Title</label>
                                <input type="text" name="contact_title" class="form-control"
                                    value="{{ old('contact_title', $page->contact_title ?? 'Get In Touch') }}"
                                    placeholder="Get In Touch">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Contact Description</label>
                                <textarea name="contact_description" class="form-control" rows="3"
                                    placeholder="Invite visitors to contact you...">{{ old('contact_description', $page->contact_description) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- ─── Right Column ─── --}}
            <div class="col-lg-4">
                {{-- Preview Card --}}
                <div class="card mb-4 border-primary">
                    <div class="card-header bg-primary text-white py-3">
                        <h5 class="card-title m-0"><i class="bi bi-eye me-2"></i>Live Info</h5>
                    </div>
                    <div class="card-body text-center">
                        @if($user->thumbnail)
                            <img src="{{ $user->thumbnail }}" class="rounded-circle mb-3 border" width="80" height="80"
                                style="object-fit:cover;">
                        @else
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold mx-auto mb-3"
                                style="width:80px;height:80px;font-size:1.5rem;">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                        @endif
                        <h5 class="fw-bold">{{ $user->name }}</h5>
                        <p class="text-muted small mb-1">{{ $user->email }}</p>
                        @if($user->phone)
                            <p class="text-muted small mb-2"><i class="bi bi-telephone me-1"></i>{{ $user->phone }}</p>
                        @endif
                        <hr>
                        <p class="small mb-1"><strong>URL:</strong></p>
                        @if($user->username)
                            <code class="small">{{ route('user.landing', $user->username) }}</code>
                        @else
                            <span class="text-muted small fst-italic">Set a username to get your URL</span>
                        @endif
                        <div class="mt-3">
                            @if($user->website_active && $user->username)
                                <a href="{{ route('user.landing', $user->username) }}" target="_blank"
                                    class="btn btn-success btn-sm w-100">
                                    <i class="bi bi-box-arrow-up-right me-1"></i>Visit Live Site
                                </a>
                            @else
                                <span class="badge bg-secondary w-100 py-2">Site Inactive</span>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Save Button --}}
                <div class="card sticky-top" style="top:80px;">
                    <div class="card-body">
                        <button type="submit" class="btn btn-primary w-100 py-3 fw-bold">
                            <i class="bi bi-save me-2"></i>Save Website Settings
                        </button>
                        @if($isAdmin)
                            <a href="{{ route('admin.website.index') }}" class="btn btn-outline-secondary w-100 mt-2">
                                <i class="bi bi-arrow-left me-1"></i>Back to Websites List
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
    <script>
        // Sync color picker with text display
        const colorInput = document.querySelector('input[name="primary_color"]');
        const colorHex = document.getElementById('colorHexDisplay');
        colorInput.addEventListener('input', () => { colorHex.value = colorInput.value; });
    </script>
@endpush