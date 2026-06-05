@extends('admin.layouts.app') 

@section('title', 'ZENSOL-Home Page Content')

@section('content')
<div class="container">
    <h2 class="mb-4">Home Page Content</h2>


    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" id="success-alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif


    <form action="{{ route('admin.home.store') }}" method="POST">
        @csrf
        <input type="hidden" name="id" value="{{ $home->id ?? '' }}">

        <!-- HERO -->
        <div class="card mb-3">
            <div class="card-header">Hero Section</div>
            <div class="card-body">
                <label>Hero Description</label>
                <textarea name="hero_description" rows="3" class="form-control">{{ old('hero_description', $home->hero_description ?? '') }}</textarea>
                @error('hero_description')<span class="text-danger">{{ $message }}</span>@enderror
            </div>
        </div>

        <!-- SERVICES -->
        <div class="card mb-3">
            <div class="card-header">Services Section</div>
            <div class="card-body">
                <label>Services Description</label>
                <textarea name="services_description" rows="3" class="form-control">{{ old('services_description', $home->services_description ?? '') }}</textarea>
                @error('services_description')<span class="text-danger">{{ $message }}</span>@enderror

                <label>AI Description</label>
                <textarea name="ai_description" rows="3" class="form-control">{{ old('ai_description', $home->ai_description ?? '') }}</textarea>
                @error('ai_description')<span class="text-danger">{{ $message }}</span>@enderror

                <label>AI Bottom Text</label>
                <textarea name="ai_bottom_text" rows="2" class="form-control">{{ old('ai_bottom_text', $home->ai_bottom_text ?? '') }}</textarea>
                @error('ai_bottom_text')<span class="text-danger">{{ $message }}</span>@enderror

                <label>Marketing Description</label>
                <textarea name="marketing_description" rows="3" class="form-control">{{ old('marketing_description', $home->marketing_description ?? '') }}</textarea>
                @error('marketing_description')<span class="text-danger">{{ $message }}</span>@enderror

                <label>Marketing Bottom Text</label>
                <textarea name="marketing_bottom_text" rows="2" class="form-control">{{ old('marketing_bottom_text', $home->marketing_bottom_text ?? '') }}</textarea>
                @error('marketing_bottom_text')<span class="text-danger">{{ $message }}</span>@enderror

                <label>Development Description</label>
                <textarea name="development_description" rows="3" class="form-control">{{ old('development_description', $home->development_description ?? '') }}</textarea>
                @error('development_description')<span class="text-danger">{{ $message }}</span>@enderror

                <label>Development Bottom Text</label>
                <textarea name="development_bottom_text" rows="2" class="form-control">{{ old('development_bottom_text', $home->development_bottom_text ?? '') }}</textarea>
                @error('development_bottom_text')<span class="text-danger">{{ $message }}</span>@enderror
            </div>
        </div>

        <!-- ABOUT -->
        <div class="card mb-3">
            <div class="card-header">About Section</div>
            <div class="card-body">
                <label>About Description</label>
                <textarea name="about_description" rows="3" class="form-control">{{ old('about_description', $home->about_description ?? '') }}</textarea>
                @error('about_description')<span class="text-danger">{{ $message }}</span>@enderror

                <label>About Content</label>
                <textarea name="about_content" rows="3" class="form-control">{{ old('about_content', $home->about_content ?? '') }}</textarea>
                @error('about_content')<span class="text-danger">{{ $message }}</span>@enderror
            </div>
        </div>

        <!-- WHY CHOOSE -->
        <div class="card mb-3">
            <div class="card-header">Why Choose Section</div>
            <div class="card-body">
                <label>Why Choose Description</label>
                <textarea name="why_choose_description" rows="3" class="form-control">{{ old('why_choose_description', $home->why_choose_description ?? '') }}</textarea>
                @error('why_choose_description')<span class="text-danger">{{ $message }}</span>@enderror

                <label>Feature 1</label>
                <textarea name="feature_desc_1" rows="2" class="form-control">{{ old('feature_desc_1', $home->feature_desc_1 ?? '') }}</textarea>
                @error('feature_desc_1')<span class="text-danger">{{ $message }}</span>@enderror

                <label>Feature 2</label>
                <textarea name="feature_desc_2" rows="2" class="form-control">{{ old('feature_desc_2', $home->feature_desc_2 ?? '') }}</textarea>
                @error('feature_desc_2')<span class="text-danger">{{ $message }}</span>@enderror

                <label>Feature 3</label>
                <textarea name="feature_desc_3" rows="2" class="form-control">{{ old('feature_desc_3', $home->feature_desc_3 ?? '') }}</textarea>
                @error('feature_desc_3')<span class="text-danger">{{ $message }}</span>@enderror

                <label>Feature 4</label>
                <textarea name="feature_desc_4" rows="2" class="form-control">{{ old('feature_desc_4', $home->feature_desc_4 ?? '') }}</textarea>
                @error('feature_desc_4')<span class="text-danger">{{ $message }}</span>@enderror
            </div>
        </div>

        <!-- REVIEWS -->
        <div class="card mb-3">
            <div class="card-header">Reviews Section</div>
            <div class="card-body">
                @for($i = 1; $i <= 3; $i++)
                    <label>Review Title {{ $i }}</label>
                    <input type="text" name="review_title_{{ $i }}" class="form-control" value="{{ old("review_title_$i", $home?->{"review_title_$i"} ?? '') }}">
                    @error("review_title_$i")<span class="text-danger">{{ $message }}</span>@enderror

                    <label>Review Description {{ $i }}</label>
                    <textarea name="review_desc_{{ $i }}" rows="2" class="form-control">{{ old("review_desc_$i", $home?->{"review_desc_$i"} ?? '') }}</textarea>
                    @error("review_desc_$i")<span class="text-danger">{{ $message }}</span>@enderror
                @endfor
            </div>
        </div>

        <!-- PROCESS -->
        <div class="card mb-3">
            <div class="card-header">Process Section</div>
            <div class="card-body">
                <label>Process Description</label>
                <textarea name="process_description" rows="3" class="form-control">{{ old('process_description', $home->process_description ?? '') }}</textarea>
                @error('process_description')<span class="text-danger">{{ $message }}</span>@enderror

                @for($i = 1; $i <= 5; $i++)
                    <label>Step {{ $i }}</label>
                    <textarea name="step_desc_{{ $i }}" rows="2" class="form-control">{{ old("step_desc_$i", $home?->{"step_desc_$i"} ?? '') }}</textarea>
                    @error("step_desc_$i")<span class="text-danger">{{ $message }}</span>@enderror
                @endfor
            </div>
        </div>

        <!-- CERTIFICATES -->
        <div class="card mb-3">
            <div class="card-header">Certificates Section</div>
            <div class="card-body">
                <label>Certificates Text</label>
                <textarea name="certificates_text" rows="2" class="form-control">{{ old('certificates_text', $home->certificates_text ?? '') }}</textarea>
                @error('certificates_text')<span class="text-danger">{{ $message }}</span>@enderror
            </div>
        </div>

        <!-- CTA -->
        <div class="card mb-3">
            <div class="card-header">CTA Section</div>
            <div class="card-body">
                <label>CTA Text</label>
                <textarea name="cta_text" rows="2" class="form-control">{{ old('cta_text', $home->cta_text ?? '') }}</textarea>
                @error('cta_text')<span class="text-danger">{{ $message }}</span>@enderror
            </div>
        </div>

        <button type="submit" class="btn btn-primary mb-5">{{ $home ? 'Update Data' : 'Save Data' }}</button>
    </form>
</div>

<script>

    // Auto dismiss after 3 seconds
        setTimeout(() => {
            const alert = document.getElementById('success-alert');
            if (alert) {
                // Bootstrap 5 alert dispose
                const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                bsAlert.close();
            }
        }, 3000);

</script>

@endsection