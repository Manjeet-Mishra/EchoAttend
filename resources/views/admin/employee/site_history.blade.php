{{-- resources/views/admin/employee/site_history.blade.php --}}
<x-app-layout>
    @php
        $user = auth()->user();
        $isAdmin = $user->role === 'admin';
        $targetUserId = request()->get('user_id'); // for admin view

        // ✅ Check if current user has an active check-in without check-out
        $lastCheckInExists = \App\Models\SiteVisit::where('user_id', $user->id)
                                ->whereNull('out_time')
                                ->exists();
    @endphp

    <div class="max-w-7xl mx-auto p-4 sm:p-6 lg:p-8">
        <div class="bg-white shadow-2xl rounded-3xl p-4 sm:p-6 border border-gray-100">
            <h2 class="text-xl sm:text-3xl font-bold text-gray-800 mb-6 flex items-center gap-2 justify-center sm:justify-start">
                🏗️ Site Visit Tracker
            </h2>

            <!-- INPUT SECTION -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6 mb-8">
                <div>
    <label class="block text-gray-700 font-semibold mb-1 text-sm sm:text-base">
        Complaint Number (Optional)
    </label>
    <input type="text" id="complain_number"
        class="w-full border-gray-300 rounded-xl shadow-sm focus:ring focus:ring-blue-200 text-sm sm:text-base mb-3">

    <label class="block text-gray-700 font-semibold mb-1 text-sm sm:text-base">
        📄 Upload WCC Report (Optional)
        <span class="text-gray-500 text-xs block">(Upload during Check-Out if applicable. Max size: 10MB)</span>
    </label>
    <input type="file" id="wcc_report"
        accept=".pdf,.jpg,.jpeg,.png"
        class="w-full border-gray-300 rounded-xl shadow-sm focus:ring focus:ring-blue-200 text-sm sm:text-base bg-gray-50">
</div>

                        
                <div>
    <label class="block text-gray-700 font-semibold mb-1 text-sm sm:text-base">Site Name</label>
    <input type="text" id="site_name"
        class="w-full border-gray-300 rounded-xl shadow-sm focus:ring focus:ring-blue-200 text-sm sm:text-base"
        placeholder="Enter site name">
</div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-1 text-sm sm:text-base">Description</label>
                    <textarea id="description" rows="2"
                        class="w-full border-gray-300 rounded-xl shadow-sm focus:ring focus:ring-blue-200 text-sm sm:text-base"></textarea>
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-1 text-sm sm:text-base">Status</label>
                    <select id="status"
                        class="w-full border-gray-300 rounded-xl shadow-sm focus:ring focus:ring-blue-200 text-sm sm:text-base">
                        <option value="pending">Pending</option>
                        <option value="completed">Done</option>
                    </select>
                </div>
            </div>

            <br>

            <!-- BUTTONS -->
            <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 12px; margin-bottom: 2rem;">
                <button id="checkInBtn"
                    style="background: linear-gradient(to right, #32CD32, #2ECC71); color: white; font-weight: 600; font-size: 1rem; padding: 0.65rem 1.2rem; border: none; border-radius: 0.9rem; box-shadow: 0 4px 10px rgba(0,0,0,0.2); cursor: pointer; transition: all 0.3s ease; flex: 1 1 100%; max-width: 250px;">
                    ✅ Check In
                </button>

                <button id="checkOutBtn"
                    style="background: linear-gradient(to right, #FF4C4C, #E63946); color: white; font-weight: 600; font-size: 1rem; padding: 0.65rem 1.2rem; border: none; border-radius: 0.9rem; box-shadow: 0 4px 10px rgba(0,0,0,0.2); cursor: pointer; transition: all 0.3s ease; flex: 1 1 100%; max-width: 250px;"
                    disabled>
                    ⏹️ Check Out
                </button>

                <button id="saveVisit"
                    style="background: linear-gradient(to right, #3B82F6, #06B6D4); color: white; font-weight: 600; font-size: 1rem; padding: 0.65rem 1.2rem; border: none; border-radius: 0.9rem; box-shadow: 0 4px 10px rgba(0,0,0,0.2); cursor: pointer; transition: all 0.3s ease; flex: 1 1 100%; max-width: 250px;">
                    💾 Save Visit
                </button>
            </div>

            <!-- CAMERA + LOCATION -->
            <div class="flex flex-col lg:flex-row gap-6 items-center justify-center">
                <div class="flex-1 flex flex-col items-center w-full sm:max-w-xs">
                    <video id="cameraPreview"
                        class="w-full aspect-[4/3] rounded-2xl border-4 border-gray-200 shadow-md object-cover bg-black"
                        autoplay playsinline></video>
                    <canvas id="snapshotCanvas" class="hidden"></canvas>
                    <img id="capturedImage"
                        class="hidden mt-3 w-full aspect-[4/3] rounded-2xl border shadow-lg object-cover" />
                </div>

                <div class="flex-1 w-full sm:max-w-md space-y-4">
                    <div class="border p-4 rounded-2xl bg-gray-50 shadow-sm">
                        <h3 class="font-semibold text-gray-700 mb-2 text-base">📍 Current Location</h3>
                        <p id="locationDisplay" class="text-sm text-gray-600">Fetching...</p>
                    </div>
                    <div class="border p-4 rounded-2xl bg-gray-50 shadow-sm">
                        <h3 class="font-semibold text-gray-700 mb-2 text-base">🕒 Time Stamp</h3>
                        <p id="timeDisplay" class="text-sm text-gray-600">—</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- HISTORY TABLE -->
        <div class="mt-8 bg-white shadow-xl rounded-3xl p-4 sm:p-6 border border-gray-100 overflow-x-auto">
            <h3 class="text-lg sm:text-2xl font-bold text-gray-800 mb-4 sm:mb-6">📜 Visit History</h3>
            <div class="min-w-full text-sm text-gray-700" style="overflow-x: auto;">
                <table class="min-w-full text-sm text-left border-collapse">
                    <thead class="bg-gray-100 text-gray-800 uppercase text-xs sm:text-sm font-semibold">
    <tr>
        <th class="px-3 py-2">#</th>
        <th class="px-3 py-2">Name</th>
        <th class="px-3 py-2">Site Name</th>
        <th class="px-3 py-2">Complaint No.</th>
        <th class="px-3 py-2">Date</th>
        <th class="px-3 py-2">In Time</th>
        <th class="px-3 py-2">Out Time</th>
        <th class="px-3 py-2">In Location</th>
        <th class="px-3 py-2">Out Location</th>
        <th class="px-3 py-2">Document</th>
        <th class="px-3 py-2">Images</th>
        <th class="px-3 py-2">Status</th>
        <th class="px-3 py-2">Description</th>

        @if($isAdmin)
            <th class="px-3 py-2">Mode</th>
            <th class="px-3 py-2">IP / Device</th>
            <th class="px-3 py-2">Validation</th>
        @endif
    </tr>
</thead>

<tbody class="divide-y divide-gray-200">
    @forelse($visits as $visit)
        <tr class="hover:bg-gray-50 transition text-xs sm:text-sm">
            <td class="px-3 py-2">{{ $loop->iteration }}</td>
            <td class="px-3 py-2 font-medium">{{ $visit->user->name }}</td>
            <td class="px-3 py-2">{{ $visit->site_name ?? '—' }}</td>
            <td class="px-3 py-2">{{ $visit->complain_number ?? '—' }}</td> {{-- ✅ Added correctly --}}
            <td class="px-3 py-2">{{ $visit->visit_date }}</td>
            <td class="px-3 py-2">{{ $visit->in_time ?? '—' }}</td>
            <td class="px-3 py-2">{{ $visit->out_time ?? '—' }}</td>

            <td class="px-3 py-2 text-blue-600 underline">
                @if($visit->location_in)
                    <a target="_blank" href="https://maps.google.com/?q={{ $visit->location_in }}">View</a>
                @else — @endif
            </td>

            <td class="px-3 py-2 text-blue-600 underline">
    @if($visit->location_out)
        <a target="_blank" href="https://maps.google.com/?q={{ $visit->location_out }}">View</a>
    @else — @endif
</td>

{{-- ✅ New Document Column --}}
<td class="px-3 py-2">
    @if($visit->doc_img)
        @php
            $ext = pathinfo($visit->doc_img, PATHINFO_EXTENSION);
        @endphp
        @if(in_array(strtolower($ext), ['jpg', 'jpeg', 'png']))
            <a href="{{ asset('storage/'.$visit->doc_img) }}" target="_blank">
                <img src="{{ asset('storage/'.$visit->doc_img) }}" class="w-10 h-10 rounded-md border object-cover" title="View Document">
            </a>
        @elseif(strtolower($ext) === 'pdf')
            <a href="{{ asset('storage/'.$visit->doc_img) }}" target="_blank" class="text-blue-600 underline">
                📄 View PDF
            </a>
        @else
            <span class="text-gray-500">—</span>
        @endif
    @else
        <span class="text-gray-400">—</span>
    @endif
</td>

<td class="px-3 py-2">
    <div class="flex items-center gap-2">
        @if($visit->in_image)
            <img src="{{ asset('storage/'.$visit->in_image) }}" class="w-10 h-10 rounded-md object-cover border">
        @endif
        @if($visit->out_image)
            <img src="{{ asset('storage/'.$visit->out_image) }}" class="w-10 h-10 rounded-md object-cover border">
        @endif
    </div>
</td>


            <td class="px-4 py-2 align-top">
                <span style="display:inline-block; padding:2px 6px; border-radius:6px;
                             background-color:
                             {{ $visit->status === 'completed' ? '#4CAF50' : ($visit->status === 'pending' ? '#FFC107' : '#9CA3AF') }};
                             color:white; font-size:0.8rem;">
                    {{ ucfirst($visit->status) }}
                </span>
            </td>

            <td class="px-3 py-2">
    @if($visit->description)
        <span class="block max-w-[150px] truncate cursor-pointer" 
              title="{{ $visit->description }}">
            {{ $visit->description }}
        </span>
    @else
        —
    @endif
</td>


            @if($isAdmin)
                <td class="px-3 py-2">{{ $visit->checkin_mode }}</td>
                <td class="px-3 py-2">{{ $visit->ip_address ?? '—' }} / {{ $visit->device_info ?? '—' }}</td>
                <td class="px-3 py-2">{{ $visit->validation_flag ? '✔️' : '❌' }}</td>
            @endif
        </tr>
    @empty
        <tr>
            <td colspan="{{ $isAdmin ? '15' : '12' }}" class="text-center py-5 text-gray-500 text-sm">
                No records found.
            </td>
        </tr>
    @endforelse
</tbody>

                </table>
            </div>
        </div>
    </div>

    {{-- ✅ JS Logic --}}
    <script>
document.addEventListener('DOMContentLoaded', () => {
    const video = document.getElementById('cameraPreview');
    const canvas = document.getElementById('snapshotCanvas');
    const img = document.getElementById('capturedImage');
    const locDisplay = document.getElementById('locationDisplay');
    const timeDisplay = document.getElementById('timeDisplay');
    const checkInBtn = document.getElementById('checkInBtn');
    const checkOutBtn = document.getElementById('checkOutBtn');
    const saveBtn = document.getElementById('saveVisit');
    const wccReport = document.getElementById('wcc_report'); // ✅ New file input

    [checkInBtn, checkOutBtn, saveBtn].forEach(btn => btn?.setAttribute('type', 'button'));

    let imageBlob = null;
    let currentLocation = '';
    let currentMode = null;

    // ✅ Server-side initial check
    let lastCheckInDone = {{ $lastCheckInExists ? 'true' : 'false' }};
    if (lastCheckInDone) {
        checkInBtn.disabled = true;
        checkOutBtn.disabled = false;
    } else {
        checkInBtn.disabled = false;
        checkOutBtn.disabled = true;
    }

    const csrf = "{{ csrf_token() }}";

    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }

    async function startCamera() {
        try {
            const stream = await navigator.mediaDevices.getUserMedia({ video: true });
            video.srcObject = stream;
        } catch {
            alert("⚠️ Please allow camera access!");
        }
    }

    function captureImage() {
        const ctx = canvas.getContext('2d');
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        ctx.drawImage(video, 0, 0);
        canvas.toBlob(blob => {
            imageBlob = blob;
            img.src = URL.createObjectURL(blob);
            img.classList.remove('hidden');
        }, 'image/jpeg', 0.6);
    }

    function getLocation() {
        if (!navigator.geolocation) {
            locDisplay.textContent = '❌ Not supported';
            return;
        }
        navigator.geolocation.getCurrentPosition(pos => {
            const { latitude, longitude } = pos.coords;
            currentLocation = `${latitude},${longitude}`;
            locDisplay.textContent = currentLocation;
        }, () => {
            locDisplay.textContent = '⚠️ Location unavailable';
        }, { enableHighAccuracy: true });
    }

    function updateTime() {
        timeDisplay.textContent = new Date().toLocaleString();
    }
    setInterval(updateTime, 1000);

    async function saveVisit() {
        if (!currentMode) {
            alert("⚠️ Please select Check In or Check Out first!");
            return;
        }
        if (!imageBlob) return alert("⚠️ Please capture a photo before saving!");
        if (!currentLocation) return alert("⚠️ Please wait for GPS location.");

        // ✅ Optional WCC file validation (only on checkout)
        if (currentMode === 'checkout' && wccReport?.files.length > 0) {
            const file = wccReport.files[0];
            const allowedTypes = ['application/pdf', 'image/jpeg', 'image/png'];
            if (!allowedTypes.includes(file.type)) {
                alert("⚠️ Invalid file type. Only PDF, JPG, PNG allowed.");
                return;
            }
            if (file.size > 10 * 1024 * 1024) {
                alert("⚠️ File size exceeds 10MB limit.");
                return;
            }
        }

        saveBtn.disabled = true;
        saveBtn.textContent = "⏳ Saving...";

        const fd = new FormData();
        fd.append('_token', csrf);
        fd.append('complain_number', document.getElementById('complain_number').value || '');
        fd.append('description', document.getElementById('description').value || '');
        fd.append('site_name', document.getElementById('site_name').value || '');
        fd.append('status', document.getElementById('status').value || 'Pending');
        fd.append('device_info', navigator.userAgent);
        fd.append('ip_address', "{{ request()->ip() }}");
        fd.append('validation_flag', 'auto');
        fd.append('checkin_mode', 'app');

        if (currentMode === 'checkin') {
            fd.append('in_image', new File([imageBlob], 'checkin.jpg', { type: 'image/jpeg' }));
            fd.append('location_in', currentLocation);
        } else {
            fd.append('out_image', new File([imageBlob], 'checkout.jpg', { type: 'image/jpeg' }));
            fd.append('location_out', currentLocation);

            // ✅ Attach WCC report if uploaded
            if (wccReport?.files.length > 0) {
                fd.append('doc_img', wccReport.files[0]);
            }
        }

        const url = currentMode === 'checkin'
            ? "{{ route('checkin') }}"
            : "{{ route('checkout') }}";

        try {
            const res = await fetch(url, { method: 'POST', body: fd });
            const data = await res.json();
            if (data.status === 'success' || res.ok) {
                alert(data.message || '✅ Visit saved successfully!');

                if (currentMode === 'checkin') {
                    lastCheckInDone = true;
                    checkInBtn.disabled = true;
                    checkOutBtn.disabled = false;
                } else {
                    lastCheckInDone = false;
                    checkInBtn.disabled = false;
                    checkOutBtn.disabled = true;
                }

                currentMode = null;
                img.classList.add('hidden');
                imageBlob = null;
                if (wccReport) wccReport.value = ''; // reset file input
            } else {
                alert(data.message || '❌ Server error while saving!');
            }
        } catch (err) {
            console.error(err);
            alert("❌ Failed to save!");
        } finally {
            saveBtn.disabled = false;
            saveBtn.textContent = "💾 Save Visit";
        }
    }

    checkInBtn.addEventListener('click', e => {
        e.preventDefault();
        currentMode = 'checkin';
        captureImage();
        getLocation();
        alert("✅ Check-In image captured! Click Save Visit.");
    });

    checkOutBtn.addEventListener('click', e => {
        e.preventDefault();
        if (!lastCheckInDone) {
            alert("⚠️ Please do Check-In first!");
            return;
        }
        currentMode = 'checkout';
        captureImage();
        getLocation();
        alert("✅ Check-Out image captured! Now click 'Save Visit' to complete.");
    });

    saveBtn.addEventListener('click', e => {
        e.preventDefault();
        saveVisit();
    });

    startCamera();
    getLocation();
    updateTime();
});
</script>

</x-app-layout>