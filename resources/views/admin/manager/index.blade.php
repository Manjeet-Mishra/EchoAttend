<x-app-layout>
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

        <h2 style="color: #333; margin-bottom: 20px; border-bottom: 2px solid #007bff; padding-bottom: 10px; font-weight: 600;">
            👥 Managers List
        </h2>

        @if($managers->count() > 0)
            @foreach($managers as $manager)
                <div style="background: #f8faff; border: 1px solid #e3e6f0; border-radius: 10px; padding: 16px 20px; margin-bottom: 15px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
                    <div>
                        <strong style="font-size: 16px; color: #222;">{{ $manager->name }}</strong><br>
                        <span style="color: #666; font-size: 14px;">{{ $manager->email }}</span>
                    </div>

                    <a href="{{ route('admin.manager.edit', $manager->id) }}" 
                       style="background: #007bff; color: white; text-decoration: none; padding: 8px 14px; border-radius: 6px; font-size: 14px; font-weight: 500; transition: background 0.2s ease-in-out;"
                       onmouseover="this.style.background='#0056b3'"
                       onmouseout="this.style.background='#007bff'">
                        Assign Employees
                    </a>
                </div>
            @endforeach
        @else
            <p style="text-align: center; color: #888; margin-top: 30px;">
                No managers found in the system.
            </p>
        @endif
    </div>
</x-app-layout>