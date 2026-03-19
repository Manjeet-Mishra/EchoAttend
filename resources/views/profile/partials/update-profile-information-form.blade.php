<section>
  <header>
    <h2 class="text-lg font-medium text-gray-900">
      {{ __('Employee Profile Information') }}
    </h2>
    <p class="mt-1 text-sm text-gray-600">
      {{ __("Update your personal and official details. Some fields may be locked based on your role.") }}
    </p>
  </header>

  <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
    @csrf
    @method('patch')

    {{-- 1️⃣ BASIC INFORMATION --}}
    <h3 class="text-md font-semibold text-indigo-700 border-b pb-1 mt-4">🧾 Basic Information</h3>
    <div>
      <x-input-label for="name" :value="__('Full Name')" />
      <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
        :value="old('name', $user->name)" readonly />
    </div>

    <div>
      <x-input-label for="employee_code" :value="__('Employee Code')" />
      <x-text-input id="employee_code" name="employee_code" type="text" class="mt-1 block w-full"
        :value="old('employee_code', $user->employee_code ?? '')"
        {{ auth()->user()->role === 'admin' ? '' : 'readonly' }} />
    </div>

    <div>
      <x-input-label for="email" :value="__('Email')" />
      <x-text-input id="email" name="email" type="email" class="mt-1 block w-full"
        :value="old('email', $user->email)" readonly />
    </div>

    <div>
      <x-input-label for="phone" :value="__('Mobile Number')" />
      <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full"
        :value="old('phone', $user->phone)" required
        {{ auth()->user()->role === 'admin' ? '' : '' }} />
    </div>

    <div>
      <x-input-label for="address" :value="__('Address')" />
      <x-text-input id="address" name="address" type="text" class="mt-1 block w-full"
        :value="old('address', $user->address ?? '')" required />
    </div>

    {{-- 2️⃣ WORK / ORGANISATION INFORMATION (ADMIN ONLY EDITABLE) --}}
    <h3 class="text-md font-semibold text-indigo-700 border-b pb-1 mt-6">🏢 Work / Organisation Info</h3>
    <div>
      <x-input-label for="department" :value="__('Department')" />
      <select id="department" name="department" class="mt-1 block w-full border-gray-300 rounded-md"
        {{ auth()->user()->role === 'admin' ? '' : 'disabled' }} required>
        <option value="">Select Department</option>
        @foreach(['HR','Finance','Sales','Marketing','Operations','IT','Support','Logistics','Legal','R&D','Admin'] as $dept)
          <option value="{{ $dept }}" {{ old('department', $user->department ?? '') == $dept ? 'selected' : '' }}>
            {{ $dept }}
          </option>
        @endforeach
      </select>
    </div>

    <div>
      <x-input-label for="designation" :value="__('Designation / Role')" />
      <select id="designation" name="designation" class="mt-1 block w-full border-gray-300 rounded-md"
        {{ auth()->user()->role === 'admin' ? '' : 'disabled' }} required>
        <option value="">Select Designation</option>
        @foreach(['Intern','Executive','Associate','Senior Associate','Manager','Senior Manager','Team Lead','Assistant Director','Director','Vice President','CEO'] as $desig)
          <option value="{{ $desig }}" {{ old('designation', $user->designation ?? '') == $desig ? 'selected' : '' }}>
            {{ $desig }}
          </option>
        @endforeach
      </select>
    </div>

    <div>
      <x-input-label for="joining_date" :value="__('Date of Joining')" />
      <x-text-input id="joining_date" name="joining_date" type="date" class="mt-1 block w-full"
        :value="old('joining_date', $user->joining_date ?? '')"
        {{ auth()->user()->role === 'admin' ? '' : 'readonly' }} required />
    </div>

    <div>
      <x-input-label for="employment_type" :value="__('Employment Type')" />
      <select id="employment_type" name="employment_type" class="mt-1 block w-full border-gray-300 rounded-md"
        {{ auth()->user()->role === 'admin' ? '' : 'disabled' }} required>
        <option value="">Select Type</option>
        @foreach(['Full-time','Part-time','Intern','Work from Home','Contract'] as $type)
          <option value="{{ $type }}" {{ old('employment_type', $user->employment_type ?? '') == $type ? 'selected' : '' }}>
            {{ $type }}
          </option>
        @endforeach
      </select>
    </div>

    {{-- 3️⃣ PERSONAL / HEALTH DETAILS --}}
    <h3 class="text-md font-semibold text-indigo-700 border-b pb-1 mt-6">💉 Personal / Health Details</h3>
    <div>
      <x-input-label for="blood_group" :value="__('Blood Group')" />
      <select id="blood_group" name="blood_group" class="mt-1 block w-full border-gray-300 rounded-md">
        <option value="">Select Blood Group</option>
        @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg)
          <option value="{{ $bg }}" {{ old('blood_group', $user->blood_group ?? '') == $bg ? 'selected' : '' }}>
            {{ $bg }}
          </option>
        @endforeach
      </select>
    </div>

    <div>
      <x-input-label for="dob" :value="__('Date of Birth')" />
      <x-text-input id="dob" name="dob" type="date" class="mt-1 block w-full"
        :value="old('dob', $user->dob ?? '')" required />
    </div>

    <div>
      <x-input-label for="gender" :value="__('Gender')" />
      <select id="gender" name="gender" class="mt-1 block w-full border-gray-300 rounded-md" required>
        <option value="">Select Gender</option>
        @foreach(['Male','Female','Other'] as $g)
          <option value="{{ $g }}" {{ old('gender', $user->gender ?? '') == $g ? 'selected' : '' }}>
            {{ $g }}
          </option>
        @endforeach
      </select>
    </div>

    <div>
      <x-input-label for="emergency_contact" :value="__('Emergency Contact Number')" />
      <x-text-input id="emergency_contact" name="emergency_contact" type="text" class="mt-1 block w-full"
        :value="old('emergency_contact', $user->emergency_contact ?? '')" />
    </div>

    {{-- 4️⃣ ACCOUNT DETAILS --}}
    <h3 class="text-md font-semibold text-indigo-700 border-b pb-1 mt-6">💻 Account Details (Admin Only)</h3>
    <div>
      <x-input-label for="status" :value="__('Status')" />
      <select id="status" name="status" class="mt-1 block w-full border-gray-300 rounded-md"
        {{ auth()->user()->role === 'admin' ? '' : 'disabled' }}>
        @foreach(['Approved','Frozen','Pending'] as $status)
          <option value="{{ strtolower($status) }}" {{ old('status', $user->status ?? '') == strtolower($status) ? 'selected' : '' }}>
            {{ $status }}
          </option>
        @endforeach
      </select>
    </div>

    <div>
      <x-input-label for="role" :value="__('Role')" />
      <select id="role" name="role" class="mt-1 block w-full border-gray-300 rounded-md"
        {{ auth()->user()->role === 'admin' ? '' : 'disabled' }}>
        @foreach(['Employee','Admin'] as $r)
          <option value="{{ strtolower($r) }}" {{ old('role', $user->role ?? '') == strtolower($r) ? 'selected' : '' }}>
            {{ $r }}
          </option>
        @endforeach
      </select>
    </div>

    {{-- 5️⃣ SALARY / PAYROLL DETAILS --}}
    <h3 class="text-md font-semibold text-indigo-700 border-b pb-1 mt-6">🪙 Salary / Payroll (Admin Only)</h3>
    <div>
      <x-input-label for="basic_salary" :value="__('Basic Salary')" />
      <x-text-input id="basic_salary" name="basic_salary" type="number" class="mt-1 block w-full"
        :value="old('basic_salary', $user->basic_salary ?? '')"
        {{ auth()->user()->role === 'admin' ? '' : 'readonly' }} />
    </div>

    <div>
      <x-input-label for="bank_account" :value="__('Bank Account No.')" />
      <x-text-input id="bank_account" name="bank_account" type="text" class="mt-1 block w-full"
        :value="old('bank_account', $user->bank_account ?? '')"
        {{ auth()->user()->role === 'admin' ? '' : 'readonly' }} />
    </div>

    <div>
      <x-input-label for="ifsc_code" :value="__('IFSC Code')" />
      <x-text-input id="ifsc_code" name="ifsc_code" type="text" class="mt-1 block w-full"
        :value="old('ifsc_code', $user->ifsc_code ?? '')"
        {{ auth()->user()->role === 'admin' ? '' : 'readonly' }} />
    </div>

    {{-- SAVE BUTTON --}}
    <div class="flex items-center gap-4 mt-6">
      <x-primary-button>{{ __('Save Changes') }}</x-primary-button>

      @if (session('status') === 'profile-updated')
        <p x-data="{ show: true }" x-show="show" x-transition
          x-init="setTimeout(() => show = false, 2000)"
          class="text-sm text-green-600">✅ Saved.</p>
      @endif
    </div>
  </form>
</section>
