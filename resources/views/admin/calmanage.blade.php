<x-app-layout>

<!-- ✅ FullCalendar CSS & JS CDN -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.14/main.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.14/index.global.min.js"></script>

<style>
/* 🌐 General Page Styling */
body { font-family: 'Segoe UI', Roboto, sans-serif; background-color: #f9fafb; margin:0; padding:0; }
.container { max-width: 1000px; margin: 30px auto; background: #fff; border-radius:14px; box-shadow:0 4px 16px rgba(0,0,0,0.08); padding:25px; }
h2, h4 { text-align:center; color:#1e293b; margin-bottom:20px; }

/* 📅 Calendar Styling */
#calendar { border:1px solid #e5e7eb; border-radius:8px; padding:10px; background:#fff; }

/* 🎛 Buttons */
.buttons { display:flex; justify-content:center; flex-wrap:wrap; gap:10px; margin:20px 0; }
button { background:#2563eb; color:white; border:none; padding:10px 20px; border-radius:8px; cursor:pointer; font-weight:500; transition:0.2s ease; }
button:hover { background:#1d4ed8; }
#resetBtn { background:#dc2626; } #resetBtn:hover { background:#b91c1c; }
#undoBtn { background:#f59e0b; } #undoBtn:hover { background:#d97706; }

/* 🧾 Week Off List */
#savedList { margin-top:25px; }
.list-item { display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; background:#f3f4f6; padding:12px 15px; margin-bottom:10px; border-radius:10px; }
.list-item span { display:inline-block; margin-right:10px; font-size:14px; font-weight:500; }
.date { color:#ef4444; font-weight:600; } .day { color:#f59e0b; } .occasion { color:#7c3aed; }
.delete-btn { background:#dc2626; color:white; border:none; border-radius:6px; padding:6px 12px; cursor:pointer; } .delete-btn:hover { background:#b91c1c; }

/* ✏️ Add/Edit Section */
#editSection { margin-top:30px; background:#f9fafb; border:1px solid #e5e7eb; border-radius:10px; padding:20px; }
#editSection input, #editSection textarea, #editSection select { width:100%; padding:10px; margin-top:8px; border:1px solid #d1d5db; border-radius:8px; font-size:15px; resize:vertical; }
#saveBtn { display:block; width:100%; margin-top:15px; background:#16a34a; } #saveBtn:hover { background:#15803d; }

/* 📌 Confirm Date Banner */
#confirmDateBanner { display:none; background:#fef3c7; border:1px solid #fbbf24; border-radius:8px; padding:12px 15px; text-align:center; font-weight:500; margin-bottom:20px; }
#confirmDateBanner button { margin-left:10px; background:#f59e0b; padding:5px 12px; font-size:14px; }
#confirmDateBanner button:hover { background:#d97706; }

/* 📱 Responsive */
@media(max-width:768px){ .container{margin:15px; padding:15px;} .list-item{flex-direction:column; align-items:flex-start;} button{width:100%;} #confirmDateBanner button{width:auto;margin-top:10px;} }
</style>

<!-- Confirm Date Banner -->
<div id="confirmDateBanner">
    Selected Date: <span id="bannerDate"></span>
    <button id="confirmDateBtn">Confirm</button>
</div>

<div class="container">
    <h2>Manage Week Off Calendar</h2>

    <!-- 🧩 Group Filter -->
    <div style="margin-bottom:20px; text-align:center;">
        <label for="groupSelect" style="font-weight:600;">Select Shift Group:</label>
        <select id="groupSelect" style="padding:8px 12px; border:1px solid #ccc; border-radius:6px; margin-left:10px;">
            <option value="">-- All Groups --</option>
            @foreach($groups as $group)
                <option value="{{ $group->id }}" {{ request('group_id') == $group->id ? 'selected' : '' }}>
                    {{ $group->group_name }}
                </option>
            @endforeach
        </select>
    </div>

    <!-- 📅 FullCalendar Display -->
    <div id="calendar"></div>

    <!-- 🧩 Buttons -->
    <div class="buttons">
        <button id="undoBtn">Undo</button>
        <button id="resetBtn">Reset All</button>
    </div>

    <!-- 🧠 Add/Edit Section -->
    <div id="editSection">
        <h4>Add New Week Off</h4>
        <select id="group_id">
            <option value="">Select Shift Group</option>
            @foreach($groups as $group)
                <option value="{{ $group->id }}">{{ $group->group_name }}</option>
            @endforeach
        </select>
        <input type="date" id="editDate" placeholder="Select Date">
        <input type="text" id="editDay" placeholder="Day (e.g. Sunday)">
        <textarea id="editOccasion" placeholder="Enter Occasion (e.g. Company Annual Day)"></textarea>
        <button id="saveBtn">Save Week Off</button>
    </div>

    <!-- 📜 Week Off List -->
    <div id="savedList">
        @foreach($weekOffs as $off)
        <div class="list-item" data-id="{{ $off->id }}">
            <span class="date">{{ $off->date }}</span>
            <span class="day">{{ $off->day }}</span>
            <span class="occasion">{{ $off->occasion }}</span>
            <span class="group" style="color:#0ea5e9;">{{ $off->group->group_name ?? 'N/A' }}</span>
            <button class="delete-btn" data-id="{{ $off->id }}">Delete</button>
        </div>
        @endforeach
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    let undoStack = [];
    const MAX_UNDO = 10;

    // 📆 FullCalendar init
    let calendarEl = document.getElementById('calendar');
    let calendar = new FullCalendar.Calendar(calendarEl, {
        initialView:'dayGridMonth',
        height:600,
        dateClick:function(info){
            $('#bannerDate').text(info.dateStr);
            $('#confirmDateBanner').slideDown();
        },
        events:[
            @foreach($weekOffs as $off)
            { title:'{{ addslashes($off->occasion) }}', start:'{{ $off->date }}', color:'#ef4444' },
            @endforeach
        ]
    });
    calendar.render();

    // Confirm Date
    $('#confirmDateBtn').click(function(){
        let selectedDate = $('#bannerDate').text();
        $('#editDate').val(selectedDate);
        let dayName = new Date(selectedDate).toLocaleDateString('en-US', { weekday: 'long' });
        $('#editDay').val(dayName);
        $('#confirmDateBanner').slideUp();
    });

    // Save Week Off
    $('#saveBtn').click(function(){
        let date=$('#editDate').val(),
            day=$('#editDay').val(),
            occasion=$('#editOccasion').val().trim(),
            group_id=$('#group_id').val();

        if(!group_id || !date || !day || !occasion){
            alert('Please fill all fields, including group.');
            return;
        }

        $.ajax({
            url:'{{ route("calmanage.store") }}',
            type:'POST',
            data:{ _token:'{{ csrf_token() }}', date, day, occasion, group_id },
            success:function(res){
                alert(res.message);
                undoStack.push({action:'add', id:res.id});
                if(undoStack.length>MAX_UNDO) undoStack.shift();
                location.reload();
            },
            error:function(err){ alert('Error: '+(err.responseJSON?.message||'Something went wrong.')); }
        });
    });

    // Delete
    $('.delete-btn').click(function(){
        let id=$(this).data('id');
        if(confirm('Delete this week off?')){
            $.ajax({ url:`/admin/manage/calendar/delete/${id}`, type:'DELETE', data:{_token:'{{ csrf_token() }}'},
                success:function(res){ alert(res.message); location.reload(); },
                error:function(){ alert('Error deleting record.'); }
            });
        }
    });

    // Reset All
    $('#resetBtn').click(function(){
        if(confirm('Are you sure you want to reset all week offs?')){
            $.ajax({ url:'{{ route("calmanage.reset") }}', type:'POST', data:{_token:'{{ csrf_token() }}'},
                success:function(res){ alert(res.message); location.reload(); },
                error:function(err){ alert('Error: '+(err.responseJSON?.message||'Unable to reset.')); }
            });
        }
    });

    // Undo
    $('#undoBtn').click(function(){
        if(undoStack.length===0){ alert('Nothing to undo!'); return; }
        let lastAction=undoStack.pop();
        if(lastAction.action==='add'){
            $.ajax({ url:`/admin/manage/calendar/undo/${lastAction.id}`, type:'DELETE', data:{_token:'{{ csrf_token() }}'},
                success:function(res){ alert(res.message); location.reload(); },
                error:function(){ alert('Undo failed.'); }
            });
        }
    });

    // Group Filter
    $('#groupSelect').change(function(){
        let group_id = $(this).val();
        let url = new URL(window.location.href);
        if(group_id) url.searchParams.set('group_id', group_id); else url.searchParams.delete('group_id');
        window.location.href = url.toString();
    });

});
</script>

</x-app-layout>
