@extends('layouts.app')

@section('title', 'Account Settings')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/vendor/css/pages/page-account-settings.css') }}" />
@endpush

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4">
    <span class="text-muted fw-light">Account Settings /</span> Account
  </h4>

  <div class="row">
    <div class="col-md-12">

      <!-- Tab nav -->
      <ul class="nav nav-pills flex-column flex-md-row mb-3">
        <li class="nav-item">
          <a class="nav-link active" href="{{ route('account') }}">
            <i class="bx bx-user me-1"></i> Account
          </a>
        </li>
      </ul>

      @if (session('success'))
        <div class="alert alert-success alert-dismissible mb-4" role="alert">
          <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

      <!-- Profile Details -->
      <div class="card mb-4">
        <h5 class="card-header">Profile Details</h5>
        <div class="card-body">
          <div class="d-flex align-items-start align-items-sm-center gap-4">
            <img src="{{ asset('assets/img/avatars/1.png') }}" alt="user-avatar" class="d-block rounded" height="100" width="100" id="uploadedAvatar" />
            <div class="button-wrapper">
              <label for="upload" class="btn btn-primary me-2 mb-4" tabindex="0">
                <span class="d-none d-sm-block">Upload new photo</span>
                <i class="bx bx-upload d-block d-sm-none"></i>
                <input type="file" id="upload" class="account-file-input" hidden accept="image/png, image/jpeg" />
              </label>
              <button type="button" class="btn btn-outline-secondary mb-4" id="resetAvatar">
                <i class="bx bx-reset d-block d-sm-none"></i>
                <span class="d-none d-sm-block">Reset</span>
              </button>
              <p class="text-muted mb-0">Allowed JPG, GIF or PNG. Max size of 800K</p>
            </div>
          </div>
        </div>

        <hr class="my-0" />

        <div class="card-body">
          <form method="POST" action="{{ route('account.update') }}">
            @csrf
            <div class="row">

              <div class="mb-3 col-md-6">
                <label for="firstName" class="form-label">First Name</label>
                <input
                  type="text"
                  class="form-control @error('first_name') is-invalid @enderror"
                  id="firstName"
                  name="first_name"
                  value="{{ old('first_name', $user->first_name ?? explode(' ', $user->name)[0] ?? '') }}"
                  placeholder="First name"
                  autofocus
                />
                @error('first_name')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="mb-3 col-md-6">
                <label for="lastName" class="form-label">Last Name</label>
                <input
                  type="text"
                  class="form-control @error('last_name') is-invalid @enderror"
                  id="lastName"
                  name="last_name"
                  value="{{ old('last_name', $user->last_name ?? '') }}"
                  placeholder="Last name"
                />
                @error('last_name')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="mb-3 col-md-6">
                <label for="email" class="form-label">E-mail</label>
                <input
                  type="email"
                  class="form-control @error('email') is-invalid @enderror"
                  id="email"
                  name="email"
                  value="{{ old('email', $user->email) }}"
                  placeholder="john.doe@example.com"
                />
                @error('email')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="mb-3 col-md-6">
                <label for="organization" class="form-label">Organization</label>
                <input type="text" class="form-control" id="organization" name="organization" value="{{ old('organization', $user->organization) }}" placeholder="Organization" />
              </div>

              <div class="mb-3 col-md-6">
                <label class="form-label" for="phoneNumber">Phone Number</label>
                <div class="input-group input-group-merge">
                  <span class="input-group-text">US (+1)</span>
                  <input type="text" id="phoneNumber" class="form-control" name="phone_number" value="{{ old('phone_number', $user->phone_number) }}" placeholder="202 555 0111" />
                </div>
              </div>

              <div class="mb-3 col-md-6">
                <label for="address" class="form-label">Address</label>
                <input type="text" class="form-control" id="address" name="address" value="{{ old('address', $user->address) }}" placeholder="Address" />
              </div>

              <div class="mb-3 col-md-6">
                <label for="state" class="form-label">State</label>
                <input type="text" class="form-control" id="state" name="state" value="{{ old('state', $user->state) }}" placeholder="California" />
              </div>

              <div class="mb-3 col-md-6">
                <label for="zipCode" class="form-label">Zip Code</label>
                <input type="text" class="form-control" id="zipCode" name="zip_code" value="{{ old('zip_code', $user->zip_code) }}" placeholder="231465" maxlength="6" />
              </div>

              <div class="mb-3 col-md-6">
                <label class="form-label" for="country">Country</label>
                <select name="country" id="country" class="form-select">
                  <option value="">Select</option>
                  @foreach(['Australia','Bangladesh','Brazil','Canada','China','France','Germany','India','Indonesia','Japan','Mexico','Russia','South Africa','Thailand','Turkey','United Arab Emirates','United Kingdom','United States'] as $c)
                    <option value="{{ $c }}" {{ old('country', $user->country ?? 'United States') === $c ? 'selected' : '' }}>{{ $c }}</option>
                  @endforeach
                </select>
              </div>

              <div class="mb-3 col-md-6">
                <label for="language" class="form-label">Language</label>
                <select name="language" id="language" class="form-select">
                  <option value="">Select Language</option>
                  <option value="en" {{ old('language', $user->language ?? 'en') === 'en' ? 'selected' : '' }}>English</option>
                  <option value="fr" {{ old('language', $user->language) === 'fr' ? 'selected' : '' }}>French</option>
                  <option value="de" {{ old('language', $user->language) === 'de' ? 'selected' : '' }}>German</option>
                  <option value="pt" {{ old('language', $user->language) === 'pt' ? 'selected' : '' }}>Portuguese</option>
                </select>
              </div>

              <div class="mb-3 col-md-6">
                <label for="timeZones" class="form-label">Timezone</label>
                <select name="timezone" id="timeZones" class="form-select">
                  <option value="">Select Timezone</option>
                  <option value="-12">(GMT-12:00) International Date Line West</option>
                  <option value="-8" {{ old('timezone', $user->timezone ?? '-8') === '-8' ? 'selected' : '' }}>(GMT-08:00) Pacific Time (US &amp; Canada)</option>
                  <option value="-7">(GMT-07:00) Mountain Time (US &amp; Canada)</option>
                  <option value="-6">(GMT-06:00) Central Time (US &amp; Canada)</option>
                  <option value="-5">(GMT-05:00) Eastern Time (US &amp; Canada)</option>
                  <option value="+7">(GMT+07:00) Bangkok, Hanoi, Jakarta</option>
                  <option value="+8">(GMT+08:00) Beijing, Singapore, Kuala Lumpur</option>
                </select>
              </div>

              <div class="mb-3 col-md-6">
                <label for="currency" class="form-label">Currency</label>
                <select name="currency" id="currency" class="form-select">
                  <option value="">Select Currency</option>
                  <option value="usd" {{ old('currency', $user->currency ?? 'usd') === 'usd' ? 'selected' : '' }}>USD</option>
                  <option value="euro">Euro</option>
                  <option value="pound">Pound</option>
                  <option value="bitcoin">Bitcoin</option>
                </select>
              </div>

            </div>

            <div class="mt-2">
              <button type="submit" class="btn btn-primary me-2">Save changes</button>
              <a href="{{ route('account') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
          </form>
        </div>
      </div>

      <!-- Delete Account -->
      <div class="card">
        <h5 class="card-header">Delete Account</h5>
        <div class="card-body">
          <div class="mb-3 col-12 mb-0">
            <div class="alert alert-warning">
              <h6 class="alert-heading fw-bold mb-1">Are you sure you want to delete your account?</h6>
              <p class="mb-0">Once you delete your account, there is no going back. Please be certain.</p>
            </div>
          </div>
          <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" id="accountActivation" />
            <label class="form-check-label" for="accountActivation">I confirm my account deactivation</label>
          </div>
          <button type="button" class="btn btn-danger" id="deactivateBtn" disabled>Deactivate Account</button>
        </div>
      </div>

    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  // Avatar preview
  document.getElementById('upload').addEventListener('change', function(e) {
    var file = e.target.files[0];
    if (!file) return;
    if (file.size > 800 * 1024) { alert('File size must be less than 800K'); return; }
    document.getElementById('uploadedAvatar').src = URL.createObjectURL(file);
  });

  document.getElementById('resetAvatar').addEventListener('click', function() {
    document.getElementById('uploadedAvatar').src = '{{ asset("assets/img/avatars/1.png") }}';
  });

  // Deactivate checkbox toggle
  document.getElementById('accountActivation').addEventListener('change', function() {
    document.getElementById('deactivateBtn').disabled = !this.checked;
  });
</script>
@endpush
