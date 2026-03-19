<x-app-layout>
    <x-slot name="header">
        Assign Employees to {{ $manager->name }}
    </x-slot>

    <div style="
        max-width: 900px;
        margin: 40px auto;
        background: #ffffff;
        padding: 30px;
        border-radius: 16px;
        box-shadow: 0 6px 18px rgba(0,0,0,0.08);
        font-family: 'Segoe UI', Arial, sans-serif;
    ">
        <!-- Back Button -->
        <a href="{{ url()->previous() }}" 
           style="display: inline-block; margin-bottom: 25px; padding: 10px 18px; background: #6c757d; color: white; border-radius: 8px; text-decoration: none; font-weight: 500; transition: background 0.2s ease-in-out;"
           onmouseover="this.style.background='#5a6268'"
           onmouseout="this.style.background='#6c757d'">
            ← Back
        </a>

        <!-- ✅ Success Message -->
        @if(session('success'))
            <div style="
                background-color: #d4edda;
                border: 1px solid #c3e6cb;
                color: #155724;
                padding: 12px 18px;
                border-radius: 8px;
                margin-bottom: 20px;
                font-weight: 500;
            ">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.manager.updateAssignments', $manager->id) }}" 
              style="margin-top: 20px;">
            @csrf
            @method('POST')

            <div style="
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                gap: 12px;
                margin-bottom: 25px;
            ">
                @foreach($employees as $emp)
                    <label style="
                        display: flex;
                        align-items: center;
                        gap: 10px;
                        background: #f8faff;
                        border: 1px solid #e3e6f0;
                        border-radius: 10px;
                        padding: 10px 14px;
                        box-shadow: 0 2px 5px rgba(0,0,0,0.03);
                        cursor: pointer;
                        transition: background 0.2s ease-in-out;
                    "
                    onmouseover="this.style.background='#eef3ff'"
                    onmouseout="this.style.background='#f8faff'">
                        <input type="checkbox" name="employees[]" value="{{ $emp->id }}"
                            {{ $manager->managedEmployees->contains($emp->id) ? 'checked' : '' }}
                            style="width: 18px; height: 18px;">
                        <span style="font-size: 15px; color: #333;">{{ $emp->name }}</span>
                    </label>
                @endforeach
            </div>

            <button type="submit" 
                    style="
                        background: #28a745;
                        color: white;
                        border: none;
                        padding: 10px 20px;
                        border-radius: 8px;
                        font-size: 15px;
                        font-weight: 500;
                        cursor: pointer;
                        transition: background 0.2s ease-in-out;
                    "
                    onmouseover="this.style.background='#218838'"
                    onmouseout="this.style.background='#28a745'">
                💾 Save Assignments
            </button>
        </form>
    </div>
</x-app-layout>