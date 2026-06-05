@extends('admin.layouts.app')

@section('title', 'ZENSOL-Services Page Content')

@section('content')

<div class="container mt-4">

    <h2 class="mb-4">Manage Services</h2>

    @if(session('success'))
        <div class="alert alert-success" id="success-alert">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
    <div class="alert alert-danger" id="success-alert">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- NAV TABS --}}
    <ul class="nav nav-tabs">
        <li class="nav-item">
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#digital">
                Digital Marketing
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#ai">
                Artificial Intelligence
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#software">
                Software Development
            </button>
        </li>
    </ul>

    @php
        $service = $service ?? (object)[];
    @endphp

    <div class="tab-content mt-4">

        {{-- ================= DIGITAL MARKETING ================= --}}
        <div class="tab-pane fade show active" id="digital">

            <form action="{{ route('admin.services.digital') }}" method="POST">
                @csrf

                <textarea  placeholder="Hero  Description"  class="form-control mb-2" name="hero_desc_digital" >{{ old('hero_desc_digital', $service->hero_desc_digital ?? '') }}</textarea>

                <textarea  placeholder= "Services Description"  class="form-control mb-2" name="services_desc_digital">{{ old('services_desc_digital', $service->services_desc_digital ?? '') }}</textarea>

                <textarea placeholder= "Why Choose Description"  class="form-control mb-2" name="choose_desc_digital" >{{ old('choose_desc_digital', $service->choose_desc_digital ?? '') }}</textarea>

                <h5>Why Cards</h5>
                @for($i=1; $i<=6; $i++)
                <input placeholder="Description" type="text" class="form-control mb-2"
                    name="card_desc_{{ $i }}"
                    value="{{ old('card_desc_'.$i, $service->{'card_desc_'.$i} ?? '') }}">
                @endfor

                <h5>Sub Servcies</h5>
                @for($i=1; $i<=5; $i++)
                <textarea class="form-control mb-2" placeholder="Description"
                    name="step_desc_{{ $i }}">{{ old('step_desc_'.$i, $service->{'step_desc_'.$i} ?? '') }}</textarea>
                @endfor

                <h5>Reviews</h5>

                <textarea class="form-control mb-2" name="review_desc_digital" placeholder= "Reviews Description">{{ old('review_desc_digital', $service->review_desc_digital ?? '') }}</textarea>

                @for($i=1; $i<=3; $i++)
                <input class="form-control mb-2" name="review_title_{{ $i }}" placeholder="Title"
                    value="{{ old('review_title_'.$i, $service->{'review_title_'.$i} ?? '') }}">

                <input class="form-control mb-2" name="review_subtitle_{{ $i }}" placeholder="Subtitle"
                    value="{{ old('review_subtitle_'.$i, $service->{'review_subtitle_'.$i} ?? '') }}">

                <textarea class="form-control mb-2" placeholder="Message" name="review_desc_{{ $i }}">{{ old('review_desc_'.$i, $service->{'review_desc_'.$i} ?? '') }}</textarea>
                @endfor

                <input type="text"  placeholder="CTA" class="form-control mb-3"
                    name="cta_text"
                    value="{{ old('cta_text', $service->cta_text ?? '') }}">

                <button class="btn btn-primary">Save Digital</button>
            </form>

        </div>

        {{-- ================= AI ================= --}}
        <div class="tab-pane fade" id="ai">

            <form action="{{ route('admin.services.ai') }}" method="POST">
                @csrf

                <textarea placeholder="Hero  Description" class="form-control mb-2" name="hero_desc_AI">{{ old('hero_desc_AI', $service->hero_desc_AI ?? '') }}</textarea>

                <textarea placeholder= "Services Description" class="form-control mb-2" name="services_desc_AI">{{ old('services_desc_AI', $service->services_desc_AI ?? '') }}</textarea>

                <textarea placeholder= "Why Choose Description" class="form-control mb-2" name="choose_desc_AI">{{ old('choose_desc_AI', $service->choose_desc_AI ?? '') }}</textarea>

                <h5>Why Cards</h5>
                @for($i=1; $i<=6; $i++)
                <input  placeholder="Description" class="form-control mb-2"
                    name="ai_card_desc_{{ $i }}"
                    value="{{ old('ai_card_desc_'.$i, $service->{'ai_card_desc_'.$i} ?? '') }}">
                @endfor

                <h5>Sub Servcies</h5>
                @for($i=1; $i<=3; $i++)
                <textarea  placeholder="Description"  class="form-control mb-2" name="ai_step_desc_{{ $i }}">{{ old('ai_step_desc_'.$i, $service->{'ai_step_desc_'.$i} ?? '') }}</textarea>
                @endfor

                <h5>Reviews</h5>

                <textarea placeholder= "Reviews Description" class="form-control mb-2" name="review_desc_AI">{{ old('review_desc_AI', $service->review_desc_AI ?? '') }}</textarea>

                @for($i=1; $i<=3; $i++)
                <input class="form-control mb-2" name="ai_review_title_{{ $i }}"  placeholder="Title"
                    value="{{ old('ai_review_title_'.$i, $service->{'ai_review_title_'.$i} ?? '') }}">

                <input class="form-control mb-2" name="ai_review_subtitle_{{ $i }}"  placeholder="Subtitle"
                    value="{{ old('ai_review_subtitle_'.$i, $service->{'ai_review_subtitle_'.$i} ?? '') }}">

                <textarea class="form-control mb-2" name="ai_review_desc_{{ $i }}" placeholder="Message"> {{ old('ai_review_desc_'.$i, $service->{'ai_review_desc_'.$i} ?? '') }}</textarea>
                @endfor

                <input type="text" class="form-control mb-3" placeholder="CTA"
                    name="ai_cta_text"
                    value="{{ old('ai_cta_text', $service->ai_cta_text ?? '') }}">

                <button class="btn btn-primary">Save AI</button>
            </form>

        </div>

        {{-- ================= SOFTWARE ================= --}}
        <div class="tab-pane fade" id="software">

            <form action="{{ route('admin.services.software') }}" method="POST">
                @csrf

                <textarea placeholder="Hero  Description" class="form-control mb-2" name="hero_desc_SD">{{ old('hero_desc_SD', $service->hero_desc_SD ?? '') }}</textarea>

                <textarea placeholder= "Services Description" class="form-control mb-2" name="services_desc_SD">{{ old('services_desc_SD', $service->services_desc_SD ?? '') }}</textarea>

                <textarea placeholder= "Why Choose Description" class="form-control mb-2" name="choose_desc_SD">{{ old('choose_desc_SD', $service->choose_desc_SD ?? '') }}</textarea>

                <h5>Why Cards</h5>
                @for($i=1; $i<=6; $i++)
                <input class="form-control mb-2" placeholder="Description"
                    name="sd_card_desc_{{ $i }}"
                    value="{{ old('sd_card_desc_'.$i, $service->{'sd_card_desc_'.$i} ?? '') }}">
                @endfor

                <h5>Sub Servcies</h5>
                @for($i=1; $i<=5; $i++)
                <textarea class="form-control mb-2" placeholder="Description"
                    name="sd_step_desc_{{ $i }}">{{ old('sd_step_desc_'.$i, $service->{'sd_step_desc_'.$i} ?? '') }}</textarea>
                @endfor

                <h5>Reviews</h5>

                <textarea placeholder= "Reviews Description" class="form-control mb-2" name="review_desc_SD">{{ old('review_desc_SD', $service->review_desc_SD ?? '') }}</textarea>

                @for($i=1; $i<=3; $i++)
                <input class="form-control mb-2" name="sd_review_title_{{ $i }}" placeholder="Title"
                    value="{{ old('sd_review_title_'.$i, $service->{'sd_review_title_'.$i} ?? '') }}">

                <input class="form-control mb-2" name="sd_review_subtitle_{{ $i }}"  placeholder="Subtitle"
                    value="{{ old('sd_review_subtitle_'.$i, $service->{'sd_review_subtitle_'.$i} ?? '') }}">

                <textarea placeholder="Message" class="form-control mb-2" name="sd_review_desc_{{ $i }}">{{ old('sd_review_desc_'.$i, $service->{'sd_review_desc_'.$i} ?? '') }}</textarea>
                @endfor

                <input type="text" class="form-control mb-3" placeholder="CTA"
                    name="sd_cta_text"
                    value="{{ old('sd_cta_text', $service->sd_cta_text ?? '') }}">

                <button class="btn btn-primary">Save Software</button>

            </form>

        </div>

    </div>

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