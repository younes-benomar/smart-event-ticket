@extends('layouts.app')

@section('content')
    @php
        $draft = $draft ?? [];
        $cities = $cities ?? collect(config('cities.morocco', []));
    @endphp

    <div class="luma-dark-bg py-5">
        <div class="container pb-5">
            @if (session('success'))
                <div class="alert alert-success rounded-4 mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @guest
                <div class="alert alert-warning rounded-4 mb-4">
                    Connectez-vous ou creez un compte pour publier l'evenement. Vous pouvez deja preparer le formulaire, votre brouillon sera conserve.
                </div>
            @endguest

            @if ($errors->any())
                <div class="alert alert-danger rounded-4 mb-4">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="row g-5" style="max-width: 1000px; margin: 0 auto;">
                <div class="col-12 col-lg-5">
                    <div class="d-flex flex-column">
                        <label class="fw-bold mb-3 text-white">Affiche de l'evenement</label>

                        <div class="image-upload-box d-flex flex-column align-items-center justify-content-center text-white-50 position-relative"
                             data-image-preview-box>
                            <div class="text-center" data-image-preview-placeholder>
                                <i class="fa-solid fa-image mb-2 text-theme" style="font-size: 3rem;"></i>
                                <h6 class="fw-bold text-white mb-1">Ajouter une image</h6>
                                <span class="small">1080x1080px recommande</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-7">
                    <form action="{{ route('events.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-4 mt-lg-0 mt-3">
                            <input type="text" name="title" class="luma-title-input w-100" placeholder="Nom de l'evenement" required value="{{ old('title', $draft['title'] ?? null) }}">
                        </div>

                        <div class="luma-section">
                            <div class="d-flex align-items-center mb-3">
                                <div style="width: 80px;" class="text-white-50 small fw-bold"><i class="fa-regular fa-circle-play me-2"></i>Debut</div>
                                <input type="date" name="start_date" class="luma-input w-100 me-2" required value="{{ old('start_date', $draft['start_date'] ?? null) }}">
                                <input type="time" name="start_time" class="luma-input w-50" required value="{{ old('start_time', $draft['start_time'] ?? null) }}">
                            </div>
                            <div class="d-flex align-items-center">
                                <div style="width: 80px;" class="text-white-50 small fw-bold"><i class="fa-regular fa-circle-stop me-2"></i>Fin</div>
                                <input type="date" name="end_date" class="luma-input w-100 me-2" required value="{{ old('end_date', $draft['end_date'] ?? null) }}">
                                <input type="time" name="end_time" class="luma-input w-50" required value="{{ old('end_time', $draft['end_time'] ?? null) }}">
                            </div>
                        </div>

                        <div class="luma-section p-0 d-flex gap-2" style="background: transparent; border: none;">
                            <div class="w-50 luma-section p-0 m-0">
                                <select name="city" class="luma-input w-100 border-0 text-white" style="background: transparent; appearance: none; cursor: pointer;" required>
                                    <option value="" disabled @selected(! old('city', $draft['city'] ?? null))>Choisir la ville</option>
                                    @foreach ($cities as $city)
                                        <option value="{{ $city }}" style="background: #303924; color: white;" @selected(old('city', $draft['city'] ?? null) === $city)>{{ $city }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="w-50 luma-section p-0 m-0">
                                <input type="text" name="location" class="luma-input w-100 border-0 text-white" placeholder="Adresse detaillee" style="background: transparent;" value="{{ old('location', $draft['location'] ?? null) }}">
                            </div>
                        </div>

                        <div class="luma-section p-0 mb-4">
                            <textarea name="description" class="luma-input w-100 border-0 text-white" rows="3" placeholder="Ajouter une description..." style="background: transparent; resize: none;">{{ old('description', $draft['description'] ?? null) }}</textarea>
                        </div>

                        <div class="mb-4">
                            <input type="file" name="image" class="form-control" accept="image/*" data-image-input>
                            @guest
                                <div class="form-text text-white-50 mt-2">Si vous n'etes pas encore connecte, l'image devra etre rechargee apres connexion.</div>
                            @endguest
                        </div>

                        <h6 class="fw-bold mb-3 text-white">Options de l'evenement</h6>
                        <div class="luma-section">
                            <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom border-secondary">
                                <span class="text-white"><i class="fa-solid fa-user-shield text-white-50 me-2"></i>Approbation requise</span>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="requires_approval" role="switch" value="1" @checked(old('requires_approval', $draft['requires_approval'] ?? false))>
                                </div>
                            </div>
                        </div>

                        <div class="luma-section mt-4 mb-4" style="background-color: rgba(255, 193, 7, 0.05); border-color: rgba(255, 193, 7, 0.2);">
                            <div class="d-flex align-items-start gap-3">
                                <i class="fa-solid fa-circle-info text-warning mt-1 fs-5"></i>
                                <div>
                                    <h6 class="fw-bold text-white mb-2">Frais et facturation</h6>
                                    <p class="text-white-50 small mb-3">L'organisation d'evenements gratuits est 100% gratuite. Pour les evenements payants, <span class="fw-bold text-white">ntla9aw?</span> preleve une commission fixe de <span class="fw-bold text-warning border-bottom border-warning">20% sur chaque billet vendu</span>.</p>

                                    <div class="form-check mt-2">
                                        <input class="form-check-input bg-transparent border-secondary cursor-pointer" type="checkbox" name="commissionCheck" id="commissionCheck" required value="1" @checked(old('commissionCheck', $draft['commissionCheck'] ?? false))>
                                        <label class="form-check-label text-white small cursor-pointer" for="commissionCheck">
                                            Je comprends et j'accepte les conditions.
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-light w-100 py-3 fw-bold fs-5 mt-2 shadow-sm text-dark" style="border-radius: 16px; background-color: white;">Creer l'evenement</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
