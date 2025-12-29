<header class="bg-white shadow-sm border-b border-gray-200">
    <div class="px-4 sm:px-6 lg:px-8 py-4 flex justify-between items-center">
        <div class="flex items-center">
            @php
                try {
                    $clinicLogo = \App\Models\Setting::get('clinic_logo', '/build/assets/dental-clinic-cartoon-11549891860vtjupuomwv.png?v=1');
                    // Check if logo file exists based on path type
                    if (str_starts_with($clinicLogo, '/storage/')) {
                        // Uploaded logo in storage
                        $relativePath = str_replace('/storage/', 'storage/', $clinicLogo);
                        $fullPath = public_path($relativePath);
                        if (!file_exists($fullPath)) {
                            $clinicLogo = '/build/assets/dental-clinic-cartoon-11549891860vtjupuomwv.png?v=1';
                        }
                    } elseif (str_starts_with($clinicLogo, '/build/assets/')) {
                        // Default or build assets logo
                        $relativePath = str_replace('/build/assets/', 'build/assets/', $clinicLogo);
                        $fullPath = public_path($relativePath);
                        if (!file_exists($fullPath)) {
                            $clinicLogo = '/build/assets/dental-clinic-cartoon-11549891860vtjupuomwv.png?v=1';
                        }
                    } else {
                        // Invalid path, use default
                        $clinicLogo = '/build/assets/dental-clinic-cartoon-11549891860vtjupuomwv.png?v=1';
                    }
                } catch (\Exception $e) {
                    $clinicLogo = '/build/assets/dental-clinic-cartoon-11549891860vtjupuomwv.png?v=1';
                }
            @endphp
            <img id="clinic-logo" src="{{ $clinicLogo }}?v={{ time() }}" alt="Logo" class="w-8 h-8 mr-3 rounded cursor-pointer" ondblclick="editClinicLogo()">
            <h1 id="clinic-name" class="text-2xl font-bold text-gray-900 cursor-pointer" ondblclick="editClinicName()">محمدالله محمدی د غاښونو کلینک</h1>
        </div>
        <div class="flex items-center space-x-4 space-x-reverse">
            <span class="text-sm text-gray-600">سلام، {{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-sm text-red-600 hover:text-red-800">وتل</button>
            </form>
        </div>
    </div>
</header>

@if(auth()->user()->role === 'admin')
<script>
function editClinicName() {
    const element = document.getElementById('clinic-name');
    const currentText = element.textContent;
    const input = document.createElement('input');
    input.type = 'text';
    input.value = currentText;
    input.className = 'text-2xl font-bold text-gray-900 border border-blue-500 rounded px-2 py-1';
    input.style.width = '300px';

    input.onblur = function() {
        saveClinicName(input.value);
        element.textContent = input.value;
        element.style.display = 'block';
        input.remove();
    };

    input.onkeydown = function(e) {
        if (e.key === 'Enter') {
            input.blur();
        } else if (e.key === 'Escape') {
            element.style.display = 'block';
            input.remove();
        }
    };

    element.style.display = 'none';
    element.parentNode.insertBefore(input, element);
    input.focus();
    input.select();
}

function saveClinicName(newName) {
    fetch('{{ route("settings.update") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            clinic_name: newName,
            _method: 'PUT'
        })
    });
}

function editClinicLogo() {
    const input = document.createElement('input');
    input.type = 'file';
    input.accept = 'image/*';
    input.style.display = 'none';

    input.onchange = function(e) {
        if (e.target.files.length > 0) {
            uploadLogo(e.target.files[0]);
        }
    };

    input.click();
}

function uploadLogo(file) {
    const formData = new FormData();
    formData.append('clinic_logo', file);
    formData.append('_method', 'PUT');

    fetch('{{ route("settings.update") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: formData
    }).then(response => {
        if (response.ok) {
            location.reload();
        }
    });
}
</script>
@endif